<aside class="hidden lg:flex w-56 bg-white border-r border-slate-100 flex-col shrink-0 h-full">
    <div class="px-4 py-3 flex items-center justify-between shrink-0">
        <a href="/dashboard" class="flex items-center gap-2">
            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <span class="text-sm font-bold text-slate-900">Smart Finance</span>
        </a>
    </div>

    <nav class="flex-1 px-3 space-y-0.5 text-xs overflow-hidden">
        @php
            $activePage = $activePage ?? 'dashboard';
            $menu = [
                ['key' => 'dashboard', 'label' => 'Dashboard', 'url' => '/dashboard', 'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
                ['key' => 'transaksi', 'label' => 'Transaksi', 'url' => '/transaksi', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                ['key' => 'analisis', 'label' => 'Analisis Pengeluaran', 'url' => '/analisis-pengeluaran', 'icon' => 'M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z'],
                ['key' => 'klasifikasi', 'label' => 'Klasifikasi Keuangan', 'url' => '/klasifikasi-keuangan', 'icon' => 'M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
                ['key' => 'rekomendasi', 'label' => 'Rekomendasi', 'url' => '/rekomendasi', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
                ['key' => 'pengaturan', 'label' => 'Pengaturan', 'url' => '/pengaturan', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z'],
            ];
        @endphp
        @foreach ($menu as $item)
        <a href="{{ $item['url'] }}" class="flex items-center gap-2 px-2.5 py-2 rounded-lg font-medium transition {{ $activePage === $item['key'] ? 'bg-primary text-white' : 'text-slate-600 hover:bg-slate-50' }}">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
            {{ $item['label'] }}
        </a>
        @endforeach
    </nav>

    <div class="px-3 mb-2 shrink-0">
        <div class="p-2.5 bg-gradient-to-br from-primary to-violet-600 rounded-xl text-white">
            <div class="flex items-center gap-1.5 mb-1">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                <span class="text-[10px] font-bold">Tingkatkan ke Premium</span>
            </div>
            <p class="text-[9px] text-indigo-100 mb-2 leading-snug">Akses fitur analisis lanjutan & rekomendasi AI.</p>
            <button class="w-full py-1 text-[9px] font-semibold bg-white text-primary rounded-lg">Upgrade Sekarang</button>
        </div>
    </div>

    <div class="p-3 space-y-2 shrink-0">
        <a href="/login" class="flex items-center gap-2 px-2 py-1.5 text-xs text-slate-500 hover:text-slate-700 transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            Logout
        </a>
        <div class="flex items-center gap-2 p-2 bg-slate-50 rounded-lg">
            <img src="https://i.pravatar.cc/80?img=47" alt="Adela Parkson" class="w-8 h-8 rounded-full object-cover">
            <div class="flex-1 min-w-0">
                <p class="text-xs font-semibold text-slate-800 truncate">Adela Parkson</p>
                <p class="text-[10px] text-slate-400">Mahasiswa</p>
            </div>
        </div>
    </div>
</aside>
