<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SyncStorageToSupabase extends Command
{
    protected $signature = 'storage:sync
                            {--from=public : Source disk containing existing files}
                            {--to= : Destination disk (defaults to filesystems.default)}
                            {--dry-run : List files without copying}';

    protected $description = 'Copy files from the local public disk to the configured storage disk (e.g. Supabase Storage) so existing images keep working in production.';

    public function handle(): int
    {
        $from = (string) $this->option('from');
        $to = $this->option('to') ?: (string) config('filesystems.default', 'public');

        if ($from === $to) {
            $this->error("Source and destination disks are the same ({$from}). Nothing to do.");

            return self::FAILURE;
        }

        $source = Storage::disk($from);
        $dest = Storage::disk($to);

        $files = $source->allFiles();

        if (empty($files)) {
            $this->info("No files found on disk [{$from}].");

            return self::SUCCESS;
        }

        $this->info(sprintf('Found %d file(s) on [%s] -> [%s].', count($files), $from, $to));

        $copied = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($files as $file) {
            if ($this->option('dry-run')) {
                $this->line("Would copy: {$file}");

                continue;
            }

            if ($dest->exists($file)) {
                $skipped++;

                continue;
            }

            try {
                $stream = $source->readStream($file);

                if ($stream === null) {
                    throw new \RuntimeException("Unable to read stream for {$file}");
                }

                $dest->writeStream($file, $stream);

                if (is_resource($stream)) {
                    fclose($stream);
                }

                $copied++;
                $this->info("Copied: {$file}");
            } catch (\Throwable $e) {
                $failed++;
                $this->error("Failed: {$file} - {$e->getMessage()}");
            }
        }

        if ($this->option('dry-run')) {
            $this->info('Dry run complete. No files were written.');

            return self::SUCCESS;
        }

        $this->info("Done. Copied: {$copied}, skipped (already exist): {$skipped}, failed: {$failed}.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
