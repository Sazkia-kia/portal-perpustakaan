
@extends('admin.layout')

@section('title', 'Profil Institusi')
@section('page-heading', 'Profil Institusi')

@section('content')

@php
    $logoUrl = null;

    if (!empty($profile->logo)) {
        if (filter_var($profile->logo, FILTER_VALIDATE_URL)) {
            $logoUrl = $profile->logo;
        } elseif (file_exists(public_path($profile->logo))) {
            $logoUrl = asset($profile->logo);
        } elseif (file_exists(storage_path('app/public/' . $profile->logo))) {
            $logoUrl = asset('storage/' . ltrim($profile->logo, '/'));
        } elseif (file_exists(public_path('storage/' . $profile->logo))) {
            $logoUrl = asset('storage/' . ltrim($profile->logo, '/'));
        }
    }
@endphp

<div class="mb-8">
    <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">
        Identitas Perpustakaan
    </p>

    <h1 class="mt-2 text-3xl font-bold text-slate-900">
        Profil Institusi
    </h1>

    <p class="mt-2 text-sm text-slate-500">
        Kelola informasi identitas dan informasi kontak perpustakaan.
        Informasi ini akan ditampilkan pada halaman publik.
    </p>
</div>

@if(session('success'))
    <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm text-green-700">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
        <p class="font-bold mb-2">Periksa kembali data berikut:</p>
        <ul class="list-disc pl-5 space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="max-w-4xl overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">

    <div class="border-b border-stone-100 bg-stone-50 px-6 py-5 sm:px-8">
        <h2 class="font-bold text-lg text-slate-900">
            Informasi Institusi
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi resmi Perpustakaan Cendekia.
        </p>
    </div>

    <form
        action="{{ route('admin.institution-profile.update') }}"
        method="POST"
        enctype="multipart/form-data"
        class="p-6 sm:p-8"
    >
        @csrf
        @method('PUT')

        <div class="space-y-7">

            <!-- Logo -->
            <div>
                <label class="mb-3 block text-sm font-semibold text-slate-700">
                    Logo Institusi
                </label>

                <div class="flex flex-col sm:flex-row items-start gap-5">

                    <div class="w-32 h-32 shrink-0 rounded-2xl border border-stone-200 bg-stone-50 flex items-center justify-center overflow-hidden">
                        @if($logoUrl)
                            <img
                                src="{{ $logoUrl }}"
                                alt="Logo {{ $profile->name }}"
                                class="w-full h-full object-contain p-3"
                                onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden');"
                            >
                            <div class="hidden flex-col items-center text-slate-400">
                                <span class="material-symbols-outlined text-4xl">image</span>
                                <span class="text-xs">Logo tidak ditemukan</span>
                            </div>
                        @else
                            <div class="flex flex-col items-center text-slate-400">
                                <span class="material-symbols-outlined text-4xl">account_balance</span>
                                <span class="mt-2 text-xs">Belum tersedia</span>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 w-full">
                        <p class="text-sm font-semibold text-slate-700">
                            Ganti logo perpustakaan
                        </p>

                        <p class="mt-1 mb-4 text-xs leading-relaxed text-slate-500">
                            Unggah logo baru dengan format JPG, JPEG, atau PNG.
                            Gunakan gambar persegi agar hasilnya lebih rapi.
                        </p>

                        <input
                            type="file"
                            name="logo"
                            id="logo"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            class="block w-full rounded-xl border border-stone-200 bg-white p-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-emerald-800 hover:file:bg-emerald-100"
                        >

                        @error('logo')
                            <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-slate-400">
                            Kosongkan jika tidak ingin mengganti logo saat ini.
                        </p>
                    </div>

                </div>
            </div>

            <div class="border-t border-stone-100"></div>

            <!-- Nama dan Email -->
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Nama Institusi <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name', $profile->name) }}"
                        required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
                        placeholder="Nama perpustakaan"
                    >

                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Email Institusi <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $profile->email) }}"
                        required
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
                        placeholder="email@perpustakaan.ac.id"
                    >

                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Telepon -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Nomor Telepon
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone', $profile->phone) }}"
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
                        placeholder="+62..."
                    >

                    @error('phone')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Website -->
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Website
                    </label>

                    <input
                        type="url"
                        name="website"
                        value="{{ old('website', $profile->website) }}"
                        class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
                        placeholder="https://example.ac.id"
                    >

                    @error('website')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Alamat -->
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Alamat Institusi <span class="text-red-500">*</span>
                </label>

                <textarea
                    name="address"
                    rows="3"
                    required
                    class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
                    placeholder="Masukkan alamat lengkap institusi"
                >{{ old('address', $profile->address) }}</textarea>

                @error('address')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Deskripsi Institusi
                </label>

                <textarea
                    name="description"
                    rows="5"
                    class="w-full rounded-xl border border-stone-200 px-4 py-3 text-sm text-slate-700 focus:border-emerald-700 focus:ring-2 focus:ring-emerald-100"
                    placeholder="Tuliskan deskripsi singkat perpustakaan..."
                >{{ old('description', $profile->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <!-- Actions -->
        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-stone-100 pt-6 sm:flex-row sm:justify-end">

            <a
                href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center justify-center rounded-xl border border-stone-200 px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-stone-50 transition"
            >
                Batal
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-800 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-emerald-900 focus:ring-4 focus:ring-emerald-100 transition"
            >
                <span class="material-symbols-outlined text-lg">save</span>
                Simpan Profil
            </button>

        </div>

    </form>
</div>

@endsection