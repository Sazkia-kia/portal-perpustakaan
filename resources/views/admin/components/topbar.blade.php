<header class="sticky top-0 z-30 flex h-20 items-center justify-between border-b border-stone-200 bg-white/95 px-4 backdrop-blur sm:px-6 lg:px-8">
    <div class="flex items-center gap-3">
        <button @click="sidebarOpen=true" class="rounded-xl border border-stone-200 p-2 text-slate-600 hover:bg-stone-50 lg:hidden" aria-label="Buka menu"><span class="material-symbols-outlined">menu</span></button>
        <div><p class="text-[10px] font-bold uppercase tracking-[.2em] text-emerald-700">Admin workspace</p><p class="text-sm font-semibold text-slate-800">@yield('page-heading','Ringkasan Perpustakaan')</p></div>
    </div>
    <div class="flex items-center gap-3">
        <div class="hidden text-right sm:block"><p class="text-xs font-semibold text-slate-700">{{ auth()->user()->name ?? 'Administrator' }}</p><p class="text-[10px] text-slate-400">Administrator</p></div>
        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 font-bold text-emerald-800">{{ strtoupper(substr(auth()->user()->name ?? 'A',0,1)) }}</div>
    </div>
</header>
