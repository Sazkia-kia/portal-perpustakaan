
@extends('admin.layout')

@section('title', 'Kelola Buku')
@section('page-heading', 'Kelola Buku')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Workspace / Koleksi</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Kelola Buku</h1>
            <p class="mt-2 text-sm text-slate-500">Kelola koleksi, informasi, stok, dan sampul buku perpustakaan.</p>
        </div>

        <a href="{{ route('admin.books.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900">
            <span class="material-symbols-outlined">add</span>
            Tambah Buku
        </a>
    </div>

    {{-- NOTIFICATION --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- SEARCH --}}
    <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm">
        <form action="{{ route('admin.books.index') }}" method="GET"
              class="flex flex-col gap-3 sm:flex-row sm:items-center">

            <div class="relative min-w-0 flex-1">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul, penulis, atau ISBN buku..."
                    class="block h-12 w-full rounded-xl border border-stone-200 bg-white pl-12 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
                >
            </div>

            <button type="submit"
                    class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-800 px-7 text-sm font-semibold text-white transition hover:bg-emerald-900">
                <span class="material-symbols-outlined text-lg">search</span>
                Cari Buku
            </button>

            @if(request('search'))
                <a href="{{ route('admin.books.index') }}"
                   class="inline-flex h-12 items-center justify-center rounded-xl border border-stone-200 px-5 text-sm font-semibold text-slate-600 hover:bg-stone-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- BOOK TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-stone-100 px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Daftar Koleksi Buku</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Total {{ $books->total() }} buku terdaftar.
                </p>
            </div>

            <span class="rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-800">
                Data Koleksi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">

                <thead class="bg-stone-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Informasi Buku</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Penerbit</th>
                        <th class="px-6 py-4">Stok</th>
                        <th class="px-6 py-4">Tahun</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($books as $book)

                        @php
                            $coverUrl = null;
                            $cover = $book->cover_image;

                            if ($cover) {
                                if (filter_var($cover, FILTER_VALIDATE_URL)) {
                                    $coverUrl = $cover;
                                } elseif (file_exists(public_path($cover))) {
                                    $coverUrl = asset($cover);
                                } elseif (file_exists(storage_path('app/public/' . $cover))) {
                                    $coverUrl = asset('storage/' . $cover);
                                } elseif (file_exists(public_path('images/' . $cover))) {
                                    $coverUrl = asset('images/' . $cover);
                                }
                            }

                            if (!$coverUrl) {
                                $fallbackNumber = (($book->id - 1) % 4) + 1;
                                $fallback = 'images/featured-book-' . $fallbackNumber . '.jpg';

                                if (file_exists(public_path($fallback))) {
                                    $coverUrl = asset($fallback);
                                }
                            }
                        @endphp

                        <tr class="transition hover:bg-stone-50">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">

                                    @if($coverUrl)
                                        <img src="{{ $coverUrl }}"
                                             alt="{{ $book->title }}"
                                             class="h-20 w-14 shrink-0 rounded-lg border border-stone-200 object-cover shadow-sm"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('images/featured-book-1.jpg') }}'">
                                    @else
                                        <div class="flex h-20 w-14 shrink-0 items-center justify-center rounded-lg bg-stone-100 text-slate-400">
                                            <span class="material-symbols-outlined text-3xl">book</span>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900">
                                            {{ $book->title }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $book->author ?? '-' }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            ISBN: {{ $book->isbn ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                    {{ $book->category ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $book->publisher ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $stock = (int) ($book->stock ?? 0);
                                @endphp

                                <span class="rounded-full px-3 py-1.5 text-xs font-semibold
                                    {{ $stock > 10 ? 'bg-emerald-50 text-emerald-700' : ($stock > 0 ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                                    {{ $stock }} Buku
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $book->publication_year ?? $book->year ?? '-' }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('admin.books.edit', $book->id) }}"
                                       class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-blue-200 text-blue-700 transition hover:bg-blue-50"
                                       title="Edit buku">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>

                                    <form action="{{ route('admin.books.destroy', $book->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 text-red-600 transition hover:bg-red-50"
                                                title="Hapus buku">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <span class="material-symbols-outlined text-5xl text-slate-300">menu_book</span>
                                <p class="mt-3 font-semibold text-slate-700">Koleksi buku belum tersedia</p>
                                <p class="mt-1 text-sm text-slate-400">Silakan tambahkan buku baru.</p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($books->hasPages())
            <div class="border-t border-stone-100 px-6 py-4">
                {{ $books->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
