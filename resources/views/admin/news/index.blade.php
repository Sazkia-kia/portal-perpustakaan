
@extends('admin.layout')

@section('title', 'Kelola Berita')
@section('page-heading', 'Kelola Berita')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Workspace / Publikasi</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-900">Kelola Berita</h1>
            <p class="mt-2 text-sm text-slate-500">Kelola artikel, informasi, dan publikasi perpustakaan.</p>
        </div>

        <a href="{{ route('admin.news.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900">
            <span class="material-symbols-outlined">add</span>
            Tambah Berita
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
        <form action="{{ route('admin.news.index') }}" method="GET"
              class="flex flex-col gap-3 sm:flex-row sm:items-center">

            <div class="relative min-w-0 flex-1">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari judul berita..."
                    class="block h-12 w-full rounded-xl border border-stone-200 bg-white pl-12 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
                >
            </div>

            <button type="submit"
                    class="inline-flex h-12 shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-800 px-7 text-sm font-semibold text-white transition hover:bg-emerald-900">
                <span class="material-symbols-outlined text-lg">search</span>
                Cari Berita
            </button>

            @if(request('search'))
                <a href="{{ route('admin.news.index') }}"
                   class="inline-flex h-12 items-center justify-center rounded-xl border border-stone-200 px-5 text-sm font-semibold text-slate-600 hover:bg-stone-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- TABLE --}}
    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-stone-100 px-6 py-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Daftar Berita</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Total {{ $news->total() }} berita terdaftar.
                </p>
            </div>

            <span class="rounded-full bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-800">
                Data Publikasi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-stone-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">Berita</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4">Tanggal</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-stone-100">

                    @forelse($news as $item)

                        @php
                            $imageUrl = null;
                            $image = $item->image;

                            if ($image) {
                                if (filter_var($image, FILTER_VALIDATE_URL)) {
                                    $imageUrl = $image;
                                } elseif (file_exists(public_path($image))) {
                                    $imageUrl = asset($image);
                                } elseif (file_exists(storage_path('app/public/' . $image))) {
                                    $imageUrl = asset('storage/' . $image);
                                }
                            }

                            if (!$imageUrl) {
                                $fallback = 'images/library-digital-service.jpg';
                                if (file_exists(public_path($fallback))) {
                                    $imageUrl = asset($fallback);
                                }
                            }
                        @endphp

                        <tr class="transition hover:bg-stone-50">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    @if($imageUrl)
                                        <img src="{{ $imageUrl }}"
                                             alt="{{ $item->title }}"
                                             class="h-16 w-24 shrink-0 rounded-xl border border-stone-200 object-cover"
                                             loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset('images/library-interior.jpg') }}'">
                                    @else
                                        <div class="flex h-16 w-24 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-slate-400">
                                            <span class="material-symbols-outlined text-3xl">image</span>
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900">
                                            {{ $item->title }}
                                        </p>
                                        <p class="mt-1 line-clamp-2 max-w-sm text-xs text-slate-500">
                                            {{ $item->excerpt ?? $item->content ?? 'Tidak ada deskripsi.' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                    {{ $item->category ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $item->created_at ? $item->created_at->format('d M Y') : '-' }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Tersimpan
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('admin.news.edit', $item->id) }}"
                                       class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-blue-200 text-blue-700 transition hover:bg-blue-50"
                                       title="Edit berita">
                                        <span class="material-symbols-outlined text-lg">edit</span>
                                    </a>

                                    <form action="{{ route('admin.news.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 text-red-600 transition hover:bg-red-50"
                                                title="Hapus berita">
                                            <span class="material-symbols-outlined text-lg">delete</span>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <span class="material-symbols-outlined text-5xl text-slate-300">article</span>
                                <p class="mt-3 font-semibold text-slate-700">Berita belum tersedia</p>
                                <p class="mt-1 text-sm text-slate-400">Silakan tambahkan berita baru.</p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if($news->hasPages())
            <div class="border-t border-stone-100 px-6 py-4">
                {{ $news->withQueryString()->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
