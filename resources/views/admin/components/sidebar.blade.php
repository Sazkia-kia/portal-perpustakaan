<div x-cloak x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" @click="sidebarOpen=false"></div>
<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-[#064E3B] text-white transition-transform duration-300 lg:translate-x-0">
    <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-[#E7C98B]"><span class="material-symbols-outlined text-2xl">local_library</span></div>
        <div><p class="font-semibold tracking-wide">Cendekia</p><p class="text-[10px] uppercase tracking-[.2em] text-emerald-100/70">Library Administration</p></div>
        <button class="ml-auto rounded-lg p-2 hover:bg-white/10 lg:hidden" @click="sidebarOpen=false" aria-label="Tutup menu"><span class="material-symbols-outlined">close</span></button>
    </div>
    <div class="px-5 pt-7 pb-3 text-[10px] font-bold uppercase tracking-[.2em] text-emerald-100/50">Menu utama</div>
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 pb-6">
        @php($links = [
            ['admin.dashboard','dashboard','Dashboard','admin.dashboard'],
            ['admin.books.index','menu_book','Koleksi Buku','admin.books.*'],
            ['admin.book-requests.index','inbox','Usulan Buku','admin.book-requests.*'],
            ['admin.news.index','article','Berita','admin.news.*'],
            ['admin.announcements.index','campaign','Pengumuman','admin.announcements.*'],
            ['admin.institution-profile.edit','account_balance','Profil Institusi','admin.institution-profile.*'],
        ])
        @foreach($links as [$route,$icon,$label,$pattern])
            <a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs($pattern) ? 'bg-white text-[#064E3B] shadow-sm' : 'text-emerald-50/80 hover:bg-white/10 hover:text-white' }}">
                <span class="material-symbols-outlined text-[20px]">{{ $icon }}</span><span>{{ $label }}</span>
                @if(request()->routeIs($pattern))<span class="ml-auto h-1.5 w-1.5 rounded-full bg-[#C9A66B]"></span>@endif
            </a>
        @endforeach
    </nav>
    <div class="border-t border-white/10 p-4">
        <a href="{{ route('home') }}" class="mb-2 flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-emerald-50/80 hover:bg-white/10"><span class="material-symbols-outlined">open_in_new</span>Lihat Website</a>
        <a href="{{ route('admin.logout') }}" class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm text-amber-100 hover:bg-red-500/20"><span class="material-symbols-outlined">logout</span>Keluar Admin</a>
    </div>
</aside>
