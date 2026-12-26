@extends('admin.layout')
@section('title','Dashboard')
@section('page-heading','Dashboard')
@section('content')
<div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
    <div><p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Overview</p><h1 class="text-3xl font-bold text-slate-900 sm:text-4xl">Selamat datang, {{ auth()->user()->name ?? 'Admin' }}.</h1><p class="mt-2 text-sm text-slate-500">Pantau aktivitas dan kelola layanan Perpustakaan Cendekia dari satu tempat.</p></div>
    <div class="rounded-xl border border-stone-200 bg-white px-4 py-3 text-sm text-slate-500"><span class="material-symbols-outlined mr-2 align-middle text-emerald-700">calendar_month</span><span id="admin-date"></span></div>
</div>
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach([['Total Koleksi',$totalBooks,'menu_book','bg-emerald-800'],['Total Usulan',$totalRequests,'inbox','bg-amber-600'],['Menunggu Review',$pendingRequests,'schedule','bg-slate-700'],['Total Berita',$totalNews,'article','bg-teal-700']] as $stat)
    <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
        <div class="mb-5 flex items-center justify-between"><div class="flex h-11 w-11 items-center justify-center rounded-xl {{ $stat[3] }} text-white"><span class="material-symbols-outlined">{{ $stat[2] }}</span></div><span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Statistik</span></div>
        <p class="text-sm text-slate-500">{{ $stat[0] }}</p><p class="mt-1 text-3xl font-bold text-slate-900" data-counter="{{ $stat[1] }}">0</p>
    </article>
    @endforeach
</div>
<div class="mt-10"><div class="mb-4"><p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Workspace</p><h2 class="mt-1 text-2xl font-bold text-slate-900">Akses cepat</h2></div>
<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    @foreach([['Kelola Buku','Atur koleksi, stok, dan sampul buku.','menu_book','admin.books.index'],['Usulan Buku','Tinjau dan proses permintaan koleksi.','inbox','admin.book-requests.index'],['Berita','Kelola artikel dan foto publikasi.','article','admin.news.index'],['Pengumuman','Atur informasi dan pengumuman aktif.','campaign','admin.announcements.index']] as $item)
    <a href="{{ route($item[3]) }}" class="group rounded-2xl border border-stone-200 bg-white p-5 transition hover:border-emerald-300 hover:shadow-lg"><div class="mb-5 flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-800 transition group-hover:bg-emerald-800 group-hover:text-white"><span class="material-symbols-outlined text-2xl">{{ $item[2] }}</span></div><h3 class="font-semibold text-slate-900">{{ $item[0] }}</h3><p class="mt-1 text-xs leading-5 text-slate-500">{{ $item[1] }}</p><span class="mt-4 inline-flex items-center gap-1 text-xs font-bold text-emerald-800">Buka halaman <span class="material-symbols-outlined text-sm">arrow_forward</span></span></a>
    @endforeach
</div></div>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',()=>{document.getElementById('admin-date').textContent=new Intl.DateTimeFormat('id-ID',{dateStyle:'full'}).format(new Date());document.querySelectorAll('[data-counter]').forEach(el=>{const n=Number(el.dataset.counter)||0,t=performance.now();function step(now){let p=Math.min((now-t)/900,1);el.textContent=Math.floor(n*(1-Math.pow(1-p,3))).toLocaleString('id-ID');if(p<1)requestAnimationFrame(step)}requestAnimationFrame(step)})});
</script>
@endpush
