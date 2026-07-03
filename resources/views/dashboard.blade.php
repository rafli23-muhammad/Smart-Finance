<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.dashboard-head', ['title' => 'Dashboard — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased">

<div class="flex h-full overflow-hidden">

    @include('partials.dashboard-sidebar', ['activePage' => 'dashboard'])

    <main class="flex-1 min-w-0 flex flex-col overflow-hidden p-4">

        {{-- Header --}}
        <div class="flex items-center justify-between shrink-0 mb-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-900">Selamat datang, Adela! 👋</h1>
                <p class="text-[11px] text-slate-500">Berikut ringkasan keuanganmu bulan ini.</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="flex items-center gap-1.5 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Mei 2024
                </button>
                <button class="relative w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                </button>
                <img src="https://i.pravatar.cc/80?img=47" alt="Adela" class="w-8 h-8 rounded-full object-cover border-2 border-primary/20">
            </div>
        </div>

        {{-- Summary cards --}}
        <div class="grid grid-cols-4 gap-2.5 shrink-0 mb-3">
            @foreach([
                ['label' => 'Total Pemasukan', 'value' => 'Rp 8.500.000', 'change' => '+12.5%', 'up' => true, 'icon_bg' => 'bg-violet-100', 'icon_color' => 'text-violet-600'],
                ['label' => 'Total Pengeluaran', 'value' => 'Rp 5.200.000', 'change' => '-8.3%', 'up' => false, 'icon_bg' => 'bg-red-100', 'icon_color' => 'text-red-500'],
                ['label' => 'Saldo', 'value' => 'Rp 3.300.000', 'change' => '+20.2%', 'up' => true, 'icon_bg' => 'bg-sky-100', 'icon_color' => 'text-sky-600'],
            ] as $card)
            <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm">
                <div class="flex items-center justify-between mb-1.5">
                    <div class="w-7 h-7 {{ $card['icon_bg'] }} rounded-lg flex items-center justify-center">
                        <svg class="w-3.5 h-3.5 {{ $card['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <span class="text-[10px] font-semibold {{ $card['up'] ? 'text-green-500' : 'text-red-500' }}">{{ $card['change'] }}</span>
                </div>
                <p class="text-[10px] text-slate-400">{{ $card['label'] }}</p>
                <p class="text-sm font-bold text-slate-900">{{ $card['value'] }}</p>
            </div>
            @endforeach
            <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm">
                <div class="w-7 h-7 bg-emerald-100 rounded-lg flex items-center justify-center mb-1.5">
                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <p class="text-[10px] text-slate-400">Status Keuangan</p>
                <p class="text-lg font-bold text-emerald-500">Sehat</p>
            </div>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-3 gap-2.5 shrink-0 mb-3" style="height: 155px">
            <div class="col-span-2 bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col">
                <div class="flex items-center justify-between mb-1 shrink-0">
                    <h3 class="text-xs font-bold text-slate-800">Tren Pemasukan vs Pengeluaran</h3>
                    <span class="text-[10px] text-slate-400 border border-slate-200 rounded px-2 py-0.5">6 Bulan</span>
                </div>
                <svg viewBox="0 0 500 100" class="w-full flex-1 min-h-0">
                    <path d="M35,75 L115,60 L195,65 L275,40 L355,50 L435,30 L490,35 L490,90 L35,90 Z" fill="#6366F1" fill-opacity="0.1"/>
                    <polyline points="35,75 115,60 195,65 275,40 355,50 435,30 490,35" fill="none" stroke="#6366F1" stroke-width="2" stroke-linecap="round"/>
                    <polyline points="35,82 115,78 195,80 275,65 355,68 435,55 490,58" fill="none" stroke="#38BDF8" stroke-width="2" stroke-linecap="round"/>
                    @foreach(['Des','Jan','Feb','Mar','Apr','Mei'] as $i => $m)
                    <text x="{{ 35 + $i * 91 }}" y="98" font-size="7" fill="#94A3B8" text-anchor="middle">{{ $m }}</text>
                    @endforeach
                </svg>
            </div>
            <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col">
                <h3 class="text-xs font-bold text-slate-800 mb-1 shrink-0">Pengeluaran per Kategori</h3>
                <div class="flex items-center gap-2 flex-1 min-h-0">
                    <svg viewBox="0 0 36 36" class="w-16 h-16 shrink-0 -rotate-90">
                        <circle cx="18" cy="18" r="14" fill="none" stroke="#F1F5F9" stroke-width="5"/>
                        <circle cx="18" cy="18" r="14" fill="none" stroke="#6366F1" stroke-width="5" stroke-dasharray="35.2 52.8"/>
                        <circle cx="18" cy="18" r="14" fill="none" stroke="#38BDF8" stroke-width="5" stroke-dasharray="22 66" stroke-dashoffset="-35.2"/>
                        <circle cx="18" cy="18" r="14" fill="none" stroke="#F472B6" stroke-width="5" stroke-dasharray="13.2 74.8" stroke-dashoffset="-57.2"/>
                        <circle cx="18" cy="18" r="14" fill="none" stroke="#FB923C" stroke-width="5" stroke-dasharray="8.8 79.2" stroke-dashoffset="-70.4"/>
                    </svg>
                    <div class="space-y-0.5 text-[9px] text-slate-500">
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-primary mr-1"></span>Makanan 40%</p>
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-sky-400 mr-1"></span>Transport 25%</p>
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-pink-400 mr-1"></span>Hiburan 15%</p>
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-orange-400 mr-1"></span>Belanja 10%</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom row --}}
        <div class="grid grid-cols-3 gap-2.5 flex-1 min-h-0">

            <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col min-h-0">
                <h3 class="text-xs font-bold text-slate-800 mb-2 shrink-0">Transaksi Terbaru</h3>
                @php
                    $transactions = [
                        ['name' => 'Uang Saku', 'cat' => 'Pemasukan', 'amount' => '+Rp 2.000.000', 'type' => 'in'],
                        ['name' => 'Makan Siang', 'cat' => 'Makanan', 'amount' => '-Rp 35.000', 'type' => 'out'],
                        ['name' => 'Gojek', 'cat' => 'Transportasi', 'amount' => '-Rp 25.000', 'type' => 'out'],
                    ];
                @endphp
                <div class="space-y-2 flex-1 min-h-0">
                    @foreach ($transactions as $tx)
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 {{ $tx['type'] === 'in' ? 'bg-emerald-100' : 'bg-red-100' }}">
                            <svg class="w-3 h-3 {{ $tx['type'] === 'in' ? 'text-emerald-600' : 'text-red-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $tx['type'] === 'in' ? 'M5 10l7-7m0 0l7 7m-7-7v18' : 'M19 14l-7 7m0 0l-7-7m7 7V3' }}"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[11px] font-semibold text-slate-800 truncate">{{ $tx['name'] }}</p>
                            <p class="text-[9px] text-slate-400">{{ $tx['cat'] }}</p>
                        </div>
                        <p class="text-[11px] font-semibold shrink-0 {{ $tx['type'] === 'in' ? 'text-emerald-600' : 'text-red-500' }}">{{ $tx['amount'] }}</p>
                    </div>
                    @endforeach
                </div>
                <a href="#" class="text-[10px] font-semibold text-primary mt-2 shrink-0">Lihat Semua →</a>
            </div>

            <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col min-h-0">
                <h3 class="text-xs font-bold text-slate-800 mb-2 shrink-0">Ringkasan Keuangan</h3>
                @php
                    $budgets = [
                        ['label' => 'Anggaran Bulanan', 'pct' => 74, 'color' => 'bg-primary'],
                        ['label' => 'Tabungan', 'pct' => 65, 'color' => 'bg-sky-500'],
                        ['label' => 'Investasi', 'pct' => 40, 'color' => 'bg-emerald-500'],
                    ];
                @endphp
                <div class="space-y-2 flex-1 min-h-0">
                    @foreach ($budgets as $b)
                    <div>
                        <div class="flex justify-between text-[10px] mb-1">
                            <span class="font-semibold text-slate-700">{{ $b['label'] }}</span>
                            <span class="text-slate-400">{{ $b['pct'] }}%</span>
                        </div>
                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full {{ $b['color'] }} rounded-full" style="width: {{ $b['pct'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mt-2 p-2 bg-primary-light rounded-lg shrink-0">
                    <p class="text-[9px] text-primary leading-snug">💡 Kamu hemat 12% lebih banyak dari bulan lalu!</p>
                </div>
            </div>

            <div class="flex flex-col gap-2.5 min-h-0">
                <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm shrink-0">
                    <h3 class="text-xs font-bold text-slate-800 mb-2">Aksi Cepat</h3>
                    <div class="grid grid-cols-4 gap-1.5">
                        @foreach(['Tambah', 'Anggaran', 'Analisis', 'Rekomendasi'] as $action)
                        <button class="flex flex-col items-center gap-1 p-1.5 border border-slate-200 rounded-lg hover:bg-slate-50 transition">
                            <div class="w-6 h-6 bg-primary-light rounded flex items-center justify-center">
                                <svg class="w-3 h-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            </div>
                            <span class="text-[8px] font-semibold text-slate-600 text-center leading-tight">{{ $action }}</span>
                        </button>
                        @endforeach
                    </div>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex-1 min-h-0 flex flex-col">
                    <div class="flex items-center justify-between mb-2 shrink-0">
                        <h3 class="text-xs font-bold text-slate-800">Transaksi Terakhir</h3>
                        <a href="#" class="text-[10px] font-semibold text-primary">Lihat Semua</a>
                    </div>
                    @php
                        $recent = [
                            ['name' => 'Uang Saku', 'date' => '17 Mei', 'amount' => '+Rp 2jt', 'type' => 'in'],
                            ['name' => 'Makan Siang', 'date' => '17 Mei', 'amount' => '-Rp 35rb', 'type' => 'out'],
                            ['name' => 'Gojek', 'date' => '16 Mei', 'amount' => '-Rp 25rb', 'type' => 'out'],
                        ];
                    @endphp
                    <div class="space-y-2 flex-1 min-h-0">
                        @foreach ($recent as $r)
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-[11px] font-semibold text-slate-800">{{ $r['name'] }}</p>
                                <p class="text-[9px] text-slate-400">{{ $r['date'] }}</p>
                            </div>
                            <p class="text-[11px] font-semibold {{ $r['type'] === 'in' ? 'text-emerald-600' : 'text-red-500' }}">{{ $r['amount'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

</body>
</html>
