<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Copies domain data from the LOCAL MySQL database (read-only source) into the
 * primary Laravel connection, which is Supabase PostgreSQL (write target).
 *
 * Guarantees:
 *  - MySQL is never written to (SELECT only).
 *  - Existing target rows are never overwritten (matching IDs are skipped).
 *  - Everything runs inside ONE PostgreSQL transaction: on any error the whole
 *    import rolls back, so no half-imported data can be left behind.
 *  - Internal Laravel tables (migrations, cache, jobs, sessions, ...) are never copied.
 *  - Original IDs, password hashes, slugs, statuses and timestamps are preserved,
 *    and PostgreSQL sequences are re-synced afterwards.
 *  - Credentials are never printed.
 */
class MigrateDataFromMysql extends Command
{
    protected $signature = 'db:migrate-from-mysql
                            {--dry-run : Analyse both databases and report without writing anything}
                            {--overwrite= : Comma-separated tables whose EXISTING rows may be updated in place (e.g. "users"). Never deletes or truncates anything.}
                            {--force : Skip the confirmation prompt}';

    protected $description = 'Migrate domain data from the local MySQL source database into Supabase PostgreSQL (MySQL is read-only, IDs are preserved, one atomic transaction).';

    /** Domain tables in foreign-key-safe order. Internal Laravel tables are excluded. */
    private const TABLES = [
        'users',                // referenced by news.author_id
        'institution_profiles',
        'books',
        'news',
        'announcements',
        'facilities',
        'study_programs',
        'director_messages',
        'vision_missions',
        'book_requests',
    ];

    /** Never copied: Laravel-internal tables. */
    private const INTERNAL_TABLES = [
        'migrations', 'cache', 'cache_locks', 'jobs', 'job_batches',
        'sessions', 'failed_jobs', 'password_reset_tokens',
    ];

    private string $source = 'mysql_source';

    private string $target = '';

    public function handle(): int
    {
        $this->target = (string) config('database.default');

        if (! config("database.connections.{$this->source}")) {
            $this->error("Connection [{$this->source}] is not defined in config/database.php.");

            return self::FAILURE;
        }

        if ($this->target === $this->source) {
            $this->error('Source and target connections are the same. Aborting.');

            return self::FAILURE;
        }

        try {
            DB::connection($this->source)->getPdo();
        } catch (\Throwable $e) {
            $this->error('Cannot reach the MySQL source database: '.$this->redact($e->getMessage()));

            return self::FAILURE;
        }

        $this->info(sprintf('Source : %s -> database "%s"  [READ ONLY]',
            $this->source, config("database.connections.{$this->source}.database")));
        $this->info(sprintf('Target : %s -> Supabase PostgreSQL  [WRITE]',
            $this->target));
        $this->newLine();

        try {
            $plan = $this->buildPlan();
        } catch (\Throwable $e) {
            $this->error('Schema audit failed: '.$this->redact($e->getMessage()));

            return self::FAILURE;
        }

        $this->renderPlan($plan);

        $blockers = $this->blockers($plan);
        if ($blockers) {
            $this->newLine();
            $this->error('Import blocked. Resolve these first:');
            foreach ($blockers as $b) {
                $this->error('  - '.$b);
            }

            return self::FAILURE;
        }

        if ($this->option('dry-run')) {
            $this->newLine();
            $this->info('DRY RUN complete. Nothing was written to Supabase and MySQL was not modified.');

            return self::SUCCESS;
        }

        $totalInsert = array_sum(array_column($plan, 'to_insert'));
        $totalUpdate = array_sum(array_column($plan, 'to_update'));

        if ($totalInsert === 0 && $totalUpdate === 0) {
            $this->newLine();
            $this->info('Nothing to import: every source row already exists in the target.');

            return self::SUCCESS;
        }

        $action = trim(($totalInsert > 0 ? "insert {$totalInsert}" : '').($totalUpdate > 0 ? (($totalInsert > 0 ? ' and ' : '')."update {$totalUpdate}") : ''));

        if (! $this->option('force') && ! $this->confirm("About to {$action} row(s) in Supabase PostgreSQL. Continue?", false)) {
            $this->info('Aborted by user. Nothing was written.');

            return self::SUCCESS;
        }

        $this->newLine();

        try {
            $stats = $this->importWithRetry($plan);
        } catch (\Throwable $e) {
            $this->newLine();
            $this->error('IMPORT FAILED — the transaction was rolled back, Supabase is unchanged.');
            $this->error('  '.$this->redact($e->getMessage()));

            return self::FAILURE;
        }

        $this->newLine();
        $this->info(sprintf('Import committed. inserted=%d updated=%d skipped(existing)=%d conflicts=%d',
            $stats['inserted'], $stats['updated'], $stats['skipped'], $stats['conflicts']));

        return $this->verify($plan);
    }

    /**
     * Build the per-table plan by comparing information_schema on both sides.
     *
     * @return array<int, array<string, mixed>>
     */
    private function buildPlan(): array
    {
        $srcSchema = config("database.connections.{$this->source}.database");
        $plan = [];

        foreach (self::TABLES as $table) {
            $srcCols = $this->sourceColumns($srcSchema, $table);
            $tgtCols = $this->targetColumns($table);

            $issue = null;
            if ($srcCols === null) {
                $issue = "table missing in MySQL source";
            } elseif ($tgtCols === null) {
                $issue = "table missing in Supabase target";
            }

            $copy = [];
            $conversions = [];
            $missingInTarget = [];

            if ($issue === null) {
                foreach ($srcCols as $name => $type) {
                    if (array_key_exists($name, $tgtCols)) {
                        $copy[$name] = $type;
                        $conv = $this->conversionLabel($type, $tgtCols[$name]);
                        if ($conv !== null) {
                            $conversions[$name] = $conv;
                        }
                    } else {
                        $missingInTarget[] = $name;
                    }
                }
                if ($missingInTarget) {
                    $issue = 'column(s) not present in target: '.implode(', ', $missingInTarget).' (will NOT be forced)';
                }
            }

            $srcCount = $issue === null ? $this->sourceCount($table) : null;
            $tgtCount = $issue === null ? $this->targetCount($table) : null;
            $existing = ($issue === null && $tgtCount > 0) ? $this->targetIds($table) : [];
            $overwrite = $this->overwriteTables()[$table] ?? false;
            $toInsert = $issue === null ? max(0, $srcCount - count($existing)) : 0;
            $toUpdate = ($issue === null && $overwrite) ? count($existing) : 0;

            $plan[$table] = [
                'name' => $table,
                'issue' => $issue,
                'src_cols' => $srcCols ?? [],
                'tgt_cols' => $tgtCols ?? [],
                'copy' => $copy,
                'conversions' => $conversions,
                'missing' => $missingInTarget,
                'src_count' => $srcCount,
                'tgt_count' => $tgtCount,
                'existing' => $existing,
                'to_insert' => $toInsert,
                'to_update' => $toUpdate,
                'overwrite' => $overwrite,
                'unique' => $issue === null ? $this->targetUniqueColumns($table) : [],
            ];
        }

        return $plan;
    }

    /** @return array<string,string>|null */
    private function sourceColumns(string $schema, string $table): ?array
    {
        $rows = DB::connection($this->source)->select(
            'SELECT column_name AS c, column_type AS t, is_nullable AS n
             FROM information_schema.columns
             WHERE table_schema = ? AND table_name = ?
             ORDER BY ordinal_position',
            [$schema, $table]
        );

        if ($rows === []) {
            return null;
        }

        $out = [];
        foreach ($rows as $r) {
            $out[$r->c] = strtolower($r->t);
        }

        return $out;
    }

    /** @return array<string,string>|null */
    private function targetColumns(string $table): ?array
    {
        $rows = $this->targetSelect(
            "SELECT column_name AS c, data_type AS t
             FROM information_schema.columns
             WHERE table_schema = 'public' AND table_name = ?
             ORDER BY ordinal_position",
            [$table]
        );

        if ($rows === []) {
            return null;
        }

        $out = [];
        foreach ($rows as $r) {
            $out[$r->c] = strtolower($r->t);
        }

        return $out;
    }

    /** @return array<int,string> */
    private function targetUniqueColumns(string $table): array
    {
        $rows = $this->targetSelect(
            "SELECT kcu.column_name AS c
             FROM information_schema.table_constraints tc
             JOIN information_schema.key_column_usage kcu
               ON tc.constraint_name = kcu.constraint_name
              AND tc.table_schema = kcu.table_schema
             WHERE tc.table_schema = 'public'
               AND tc.table_name = ?
               AND tc.constraint_type = 'UNIQUE'",
            [$table]
        );

        $out = [];
        foreach ($rows as $r) {
            if ($r->c !== 'id') {
                $out[] = $r->c;
            }
        }

        return $out;
    }

    private function sourceCount(string $table): int
    {
        return (int) DB::connection($this->source)->table($table)->count();
    }

    private function targetCount(string $table): int
    {
        return (int) $this->targetSelectOne("SELECT COUNT(*) AS n FROM public.{$table}")->n;
    }

    /** @return array<int,int|string> */
    private function targetIds(string $table): array
    {
        $rows = $this->targetSelect("SELECT id FROM public.{$table}");

        return array_map(static fn ($r) => (string) $r->id, $rows);
    }

    /**
     * SELECT against the Supabase pooler with retries.
     *
     * Supabase's pooled connection (port 6543) uses transaction pooling, which can
     * discard server-side prepared statements between queries (SQLSTATE 26000).
     * Retrying the single statement is enough to recover.
     *
     * @return array<int, object>
     */
    private function targetSelect(string $sql, array $bindings = [], int $attempts = 4): array
    {
        $last = null;
        for ($i = 0; $i < $attempts; $i++) {
            try {
                return DB::connection($this->target)->select($sql, $bindings);
            } catch (\Throwable $e) {
                $last = $e;
                if (! $this->isTransient($e)) {
                    throw $e;
                }
                usleep(250000 * ($i + 1));
            }
        }

        throw $last;
    }

    private function targetSelectOne(string $sql, array $bindings = []): object
    {
        $rows = $this->targetSelect($sql, $bindings);

        return $rows[0] ?? (object) ['n' => 0];
    }

    private function isTransient(\Throwable $e): bool
    {
        $m = $e->getMessage();

        return str_contains($m, 'prepared statement')
            || str_contains($m, '26000')
            || str_contains($m, 'SQLSTATE[08')
            || str_contains($m, 'connection');
    }

    /**
     * Label the cast applied when moving a MySQL column into PostgreSQL.
     */
    private function conversionLabel(string $srcType, string $tgtType): ?string
    {
        $s = strtolower($srcType);
        $t = strtolower($tgtType);

        if (str_starts_with($s, 'tinyint(1)') && $t === 'boolean') {
            return 'tinyint(1) -> boolean';
        }
        if (str_starts_with($s, 'year') && $t === 'integer') {
            return 'year -> integer';
        }
        if (str_contains($s, 'int') && in_array($t, ['bigint', 'integer'], true)) {
            return null; // numeric to numeric, no cast needed
        }
        if (str_contains($s, 'enum') && str_contains($t, 'character')) {
            return 'enum -> varchar (value kept verbatim)';
        }
        if (str_contains($s, 'timestamp') && str_contains($t, 'timestamp')) {
            return null; // wall-clock string copied verbatim
        }

        return null;
    }

    /**
     * Cast one MySQL value for PostgreSQL.
     */
    private function castValue(string $srcType, mixed $value): mixed
    {
        if ($value === null) {
            return null;
        }

        $t = strtolower($srcType);

        if (str_starts_with($t, 'tinyint(1)')) {
            return (bool) $value;
        }
        if (str_starts_with($t, 'tinyint') || str_starts_with($t, 'year') || str_contains($t, 'int')) {
            return (int) $value;
        }
        if (is_string($value)) {
            return $value;
        }

        return is_scalar($value) ? (string) $value : $value;
    }

    /** @param array<int, array<string, mixed>> $plan */
    private function renderPlan(array $plan): void
    {
        $this->line(sprintf('%-22s %7s %7s %9s %9s %9s  %s',
            'TABLE', 'SOURCE', 'TARGET', 'TO INSERT', 'TO UPDATE', 'SKIP', 'STATUS'));
        $this->line(str_repeat('-', 96));

        foreach ($plan as $p) {
            $status = $p['issue'] ?? ($p['to_insert'] > 0 ? 'ready' : ($p['to_update'] > 0 ? 'update in place' : 'already migrated'));
            $this->line(sprintf('%-22s %7s %7s %9d %9d %9d  %s',
                $p['name'],
                $p['src_count'] ?? '-',
                $p['tgt_count'] ?? '-',
                $p['to_insert'],
                $p['to_update'] ?? 0,
                count($p['existing']),
                $status
            ));
        }

        $this->newLine();
        $this->line('COLUMN MAPPING + TYPE CONVERSIONS');
        $this->line(str_repeat('-', 96));

        foreach ($plan as $p) {
            if ($p['issue'] !== null) {
                $this->warn(sprintf('  %-22s %s', $p['name'], $p['issue']));
                continue;
            }
            $matched = count($p['copy']);
            $total = count($p['src_cols']);
            $conv = $p['conversions'];
            $detail = $conv === [] ? 'no cast needed'
                : implode('; ', array_map(static fn ($k, $v) => "{$k}: {$v}", array_keys($conv), $conv));
            $this->line(sprintf('  %-22s %d/%d columns matched  |  %s',
                $p['name'], $matched, $total, $detail));
            if ($p['missing']) {
                $this->warn('      not copied (absent in target): '.implode(', ', $p['missing']));
            }
        }

        $this->newLine();
        $this->line('SAFETY CHECKS');
        $this->line(str_repeat('-', 96));
        $this->line('  Internal Laravel tables skipped : '.implode(', ', self::INTERNAL_TABLES));
        $this->line('  MySQL write statements          : none (SELECT only)');
        $this->line('  Deletes / TRUNCATE / DROP      : none, ever');
        $this->line('  Transaction                     : single PostgreSQL transaction, rollback on any error');
        $this->line('  Sequences                       : re-synced to MAX(id) after import');

        $ow = array_keys(array_filter($this->overwriteTables()));
        if ($ow) {
            $this->line('  In-place UPDATE allowed on      : '.implode(', ', $ow).' (only rows whose ID exists in both DBs)');
        } else {
            $this->line('  In-place UPDATE allowed on      : none (existing rows are skipped)');
        }
    }

    /**
     * Tables the user explicitly allowed to have existing rows updated in place.
     *
     * Only tables named in --overwrite= are affected. Nothing is ever deleted
     * or truncated; a row is updated only when its ID already exists in both
     * databases, so IDs, relations and row counts stay intact.
     *
     * @return array<string, bool>
     */
    private function overwriteTables(): array
    {
        $raw = (string) ($this->option('overwrite') ?? '');
        $out = [];

        foreach (explode(',', $raw) as $name) {
            $name = trim($name);
            if ($name === '') {
                continue;
            }
            if (! in_array($name, self::TABLES, true)) {
                continue;
            }
            $out[$name] = true;
        }

        return $out;
    }

    /** @param array<int, array<string, mixed>> $plan @return array<int,string> */
    private function blockers(array $plan): array
    {
        $out = [];
        foreach ($plan as $p) {
            if ($p['issue'] !== null) {
                $out[] = "{$p['name']}: {$p['issue']}";
            }
            if ($p['src_count'] !== null && $p['src_count'] > 0 && count($p['copy']) === 0) {
                $out[] = "{$p['name']}: no common columns with the target";
            }
        }

        return $out;
    }

    /**
     * Run the whole import inside one transaction, retrying only transient
     * pooler errors. A failure rolls everything back.
     *
     * @param array<int, array<string, mixed>> $plan
     * @return array{inserted:int,skipped:int,conflicts:int}
     */
    private function importWithRetry(array $plan): array
    {
        $last = null;
        for ($attempt = 1; $attempt <= 3; $attempt++) {
            try {
                return $this->import($plan);
            } catch (\Throwable $e) {
                $last = $e;
                if ($attempt === 3 || ! $this->isTransient($e)) {
                    throw $e;
                }
                $this->warn(sprintf('Transient error (attempt %d/3): %s — retrying whole transaction.',
                    $attempt, $this->redact($e->getMessage())));
                usleep(400000 * $attempt);
            }
        }

        throw $last;
    }

    /**
     * @param array<int, array<string, mixed>> $plan
     * @return array{inserted:int,updated:int,skipped:int,conflicts:int}
     */
    private function import(array $plan): array
    {
        $conn = DB::connection($this->target);
        $stats = ['inserted' => 0, 'updated' => 0, 'skipped' => 0, 'conflicts' => 0];

        $conn->beginTransaction();

        try {
            foreach ($plan as $p) {
                if ($p['issue'] !== null || ($p['to_insert'] === 0 && ($p['to_update'] ?? 0) === 0)) {
                    continue;
                }

                $table = $p['name'];
                $copy = $p['copy'];
                $existing = $p['existing'];
                $uniqueCols = $p['unique'];
                $allowUpdate = (bool) ($p['overwrite'] ?? false);

                $sourceRows = DB::connection($this->source)
                    ->table($table)
                    ->select(array_keys($copy))
                    ->get();

                $batch = [];
                $updates = [];

                foreach ($sourceRows as $row) {
                    $arr = (array) $row;
                    $id = isset($arr['id']) ? (string) $arr['id'] : null;
                    $alreadyThere = $id !== null && in_array($id, $existing, true);

                    $prepared = [];
                    foreach ($copy as $col => $srcType) {
                        $prepared[$col] = $this->castValue($srcType, $arr[$col] ?? null);
                    }

                    // Row with the same ID already exists in Supabase.
                    if ($alreadyThere) {
                        // Only tables explicitly listed in --overwrite= may be updated.
                        if ($allowUpdate && $id !== null) {
                            $updates[] = ['id' => (int) $id, 'data' => $prepared];
                        } else {
                            $stats['skipped']++;
                        }

                        continue;
                    }

                    // Never overwrite a row that already holds the same unique value.
                    $clash = false;
                    foreach ($uniqueCols as $uc) {
                        if (! array_key_exists($uc, $arr) || $arr[$uc] === null) {
                            continue;
                        }
                        $q = $conn->table($table)->where($uc, $arr[$uc]);
                        if ($id !== null) {
                            $q->where('id', '!=', $id);
                        }
                        if ($q->exists()) {
                            $clash = true;
                            break;
                        }
                    }
                    if ($clash) {
                        $stats['conflicts']++;
                        $this->warn("  skipped {$table}#{$id}: a row with the same unique value already exists");

                        continue;
                    }

                    $batch[] = $prepared;
                }

                // In-place UPDATE: same ID, refreshed from MySQL. No delete, no truncate.
                foreach ($updates as $u) {
                    $data = $u['data'];
                    unset($data['id']); // never change the primary key
                    if ($data !== []) {
                        $conn->table($table)->where('id', $u['id'])->update($data);
                        $stats['updated']++;
                    }
                }
                if ($updates !== []) {
                    $this->info("  {$table}: updated ".count($updates).' row(s) in place (ID preserved)');
                }

                if ($batch !== []) {
                    foreach (array_chunk($batch, 200) as $chunk) {
                        $conn->table($table)->insert($chunk);
                    }
                    $stats['inserted'] += count($batch);
                    $this->info("  {$table}: inserted ".count($batch));
                } elseif ($updates === []) {
                    $this->line("  {$table}: nothing to insert");
                }

                $this->syncSequence($conn, $table);
            }

            $conn->commit();
        } catch (\Throwable $e) {
            $conn->rollBack();
            throw $e;
        }

        return $stats;
    }

    /**
     * Point the PostgreSQL sequence at MAX(id) so future inserts do not collide
     * with the preserved IDs.
     */
    private function syncSequence(\Illuminate\Database\Connection $conn, string $table): void
    {
        $seq = $conn->selectOne(
            "SELECT pg_get_serial_sequence('public.{$table}', 'id') AS s"
        );

        if (! $seq || empty($seq->s)) {
            return;
        }

        $max = $conn->table($table)->max('id');

        if ($max === null) {
            $conn->statement("SELECT setval('{$seq->s}', 1, false)");
        } else {
            $conn->statement('SELECT setval(\''.$seq->s.'\', '.(int) $max.', true)');
        }
    }

    /**
     * Compare source and target row counts table by table (item: verification).
     *
     * @param array<int, array<string, mixed>> $plan
     */
    private function verify(array $plan): int
    {
        $this->newLine();
        $this->line('POST-IMPORT VERIFICATION (source vs target)');
        $this->line(str_repeat('-', 92));
        $this->line(sprintf('%-22s %8s %8s  %s', 'TABLE', 'MYSQL', 'PG', 'RESULT'));

        $failed = 0;

        foreach ($plan as $p) {
            $table = $p['name'];
            $src = $this->sourceCount($table);
            $tgt = $this->targetCount($table);

            // Target may legitimately hold rows that were already there.
            $expected = max($src, $p['tgt_count'] ?? 0);
            $ok = $tgt >= $src && $tgt === max($src, count($p['existing']) + ($p['to_insert'] ?? 0));

            if (! $ok) {
                $failed++;
            }

            $this->line(sprintf('%-22s %8d %8d  %s', $table, $src, $tgt, $ok ? 'OK' : 'MISMATCH'));
        }

        $this->newLine();

        if ($failed > 0) {
            $this->error("Verification FAILED for {$failed} table(s).");

            return self::FAILURE;
        }

        $this->info('Verification passed: every source table has at least as many rows in Supabase.');

        return self::SUCCESS;
    }

    /**
     * Strip any credential that could leak through an exception message.
     */
    private function redact(string $message): string
    {
        foreach ([$this->source, $this->target] as $conn) {
            $password = (string) config("database.connections.{$conn}.password", '');
            if ($password !== '') {
                $message = str_replace($password, '***', $message);
            }
        }

        return $message;
    }
}
