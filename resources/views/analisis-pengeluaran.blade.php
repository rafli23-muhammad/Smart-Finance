<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.dashboard-head', ['title' => 'Analisis Pengeluaran — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased">

<div class="flex h-full overflow-hidden">

    @include('partials.dashboard-sidebar', ['activePage' => 'analisis'])

    <main class="flex-1 flex flex-col overflow-hidden p-4 min-w-0">

        {{-- Header --}}
        <div class="flex items-center justify-between shrink-0 mb-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-900">Analisis Pengeluaran</h1>
                <p class="text-[11px] text-slate-500">Pantau dan analisis pola pengeluaranmu secara mendalam.</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="flex items-center gap-1 px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] text-slate-600">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    1 Mei – 31 Mei 2024
                </button>
                <button class="flex items-center gap-1 px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] text-slate-600">
                    Dibandingkan: April 2024
                </button>
                <button class="flex items-center gap-1 px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] text-slate-600">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Export
                </button>
                <button class="relative w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                </button>
                <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-xs font-bold">A</div>
            </div>
        </div>

        {{-- Summary cards --}}
        <div class="grid grid-cols-4 gap-2 shrink-0 mb-3">
            <div class="bg-white rounded-xl border border-slate-100 p-2.5 shadow-sm">
                <p class="text-[9px] text-slate-400 mb-0.5">Total Pengeluaran</p>
                <p class="text-sm font-bold text-slate-900">Rp 5.200.000</p>
                <p class="text-[9px] font-semibold text-red-500 mt-0.5">↓ -8.3% vs April 2024</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-100 p-2.5 shadow-sm">
                <p class="text-[9px] text-slate-400 mb-0.5">Rata-rata per Hari</p>
                <p class="text-sm font-bold text-slate-900">Rp 167.742</p>
                <p class="text-[9px] font-semibold text-green-500 mt-0.5">↑ +5.6% vs April 2024</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-100 p-2.5 shadow-sm">
                <p class="text-[9px] text-slate-400 mb-0.5">Pengeluaran Tertinggi</p>
                <p class="text-sm font-bold text-slate-900">Rp 1.500.000</p>
                <p class="text-[9px] text-slate-400 mt-0.5">Belanja Bulanan · 17 Mei 2024</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-100 p-2.5 shadow-sm">
                <p class="text-[9px] text-slate-400 mb-0.5">Kategori Terbesar</p>
                <p class="text-sm font-bold text-violet-600">Makanan</p>
                <p class="text-[9px] text-slate-400 mt-0.5">40% dari total pengeluaran</p>
            </div>
        </div>

        {{-- Charts row 1 --}}
        <div class="grid grid-cols-3 gap-2 shrink-0 mb-3" style="height: 140px">
            <div class="col-span-2 bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col">
                <h3 class="text-xs font-bold text-slate-800 mb-2 shrink-0">Pengeluaran per Kategori</h3>
                <div class="flex items-end justify-between gap-2 flex-1 min-h-0 px-1">
                    @php
                        $bars = [
                            ['label' => 'Makanan', 'value' => '2.08jt', 'h' => '85%', 'color' => 'bg-primary'],
                            ['label' => 'Transport', 'value' => '1.3jt', 'h' => '55%', 'color' => 'bg-sky-500'],
                            ['label' => 'Hiburan', 'value' => '780rb', 'h' => '35%', 'color' => 'bg-pink-400'],
                            ['label' => 'Belanja', 'value' => '520rb', 'h' => '25%', 'color' => 'bg-orange-400'],
                            ['label' => 'Lainnya', 'value' => '520rb', 'h' => '25%', 'color' => 'bg-slate-400'],
                        ];
                    @endphp
                    @foreach ($bars as $bar)
                    <div class="flex-1 flex flex-col items-center justify-end h-full">
                        <span class="text-[8px] text-slate-500 mb-0.5">Rp {{ $bar['value'] }}</span>
                        <div class="w-full {{ $bar['color'] }} rounded-t-md" style="height: {{ $bar['h'] }}"></div>
                        <span class="text-[8px] text-slate-400 mt-1 truncate w-full text-center">{{ $bar['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col">
                <h3 class="text-xs font-bold text-slate-800 mb-1 shrink-0">Persentase Pengeluaran</h3>
                <div class="flex items-center gap-2 flex-1 min-h-0">
                    <div class="relative shrink-0">
                        <svg viewBox="0 0 36 36" class="w-20 h-20 -rotate-90">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#F1F5F9" stroke-width="5"/>
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#6366F1" stroke-width="5" stroke-dasharray="35.2 52.8"/>
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#38BDF8" stroke-width="5" stroke-dasharray="22 66" stroke-dashoffset="-35.2"/>
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#F472B6" stroke-width="5" stroke-dasharray="13.2 74.8" stroke-dashoffset="-57.2"/>
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#FB923C" stroke-width="5" stroke-dasharray="8.8 79.2" stroke-dashoffset="-70.4"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-[8px] text-slate-400">Total</span>
                            <span class="text-[9px] font-bold text-slate-800">5.2jt</span>
                        </div>
                    </div>
                    <div class="space-y-0.5 text-[8px] text-slate-500 flex-1">
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-primary mr-1"></span>Makanan 40%</p>
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-sky-400 mr-1"></span>Transport 25%</p>
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-pink-400 mr-1"></span>Hiburan 15%</p>
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-orange-400 mr-1"></span>Belanja 10%</p>
                        <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-400 mr-1"></span>Lainnya 10%</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Charts row 2 + insights --}}
        <div class="grid grid-cols-3 gap-2 shrink-0 mb-3" style="height: 120px">
            <div class="col-span-2 bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col">
                <h3 class="text-xs font-bold text-slate-800 mb-1 shrink-0">Tren Pengeluaran Bulanan</h3>
                <svg viewBox="0 0 400 70" class="w-full flex-1 min-h-0">
                    <polyline points="0,55 40,50 80,48 120,42 160,45 200,38 240,40 280,35 320,38 360,30 400,32" fill="none" stroke="#6366F1" stroke-width="2" stroke-linecap="round"/>
                    <polyline points="0,58 40,55 80,52 120,50 160,48 200,45 240,47 280,42 320,44 360,40 400,42" fill="none" stroke="#94A3B8" stroke-width="1.5" stroke-dasharray="4 3" stroke-linecap="round"/>
                    @foreach([1,5,10,15,20,25,30] as $i => $d)
                    <text x="{{ $i * 66 }}" y="68" font-size="6" fill="#94A3B8" text-anchor="middle">{{ $d }}</text>
                    @endforeach
                </svg>
                <div class="flex gap-3 shrink-0">
                    <span class="flex items-center gap-1 text-[8px] text-slate-500"><span class="w-2 h-0.5 bg-primary rounded"></span> Mei 2024</span>
                    <span class="flex items-center gap-1 text-[8px] text-slate-500"><span class="w-2 h-0.5 bg-slate-400 rounded border-dashed"></span> April 2024</span>
                </div>
            </div>
            <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col">
                <h3 class="text-xs font-bold text-slate-800 mb-1.5 shrink-0">Insight Pengeluaran</h3>
                <div class="space-y-1 flex-1 min-h-0 overflow-hidden">
                    <div class="p-1.5 bg-red-50 border border-red-100 rounded-lg">
                        <p class="text-[8px] text-red-700 leading-snug">🔴 Pengeluaran makanan naik 15% dibanding April</p>
                    </div>
                    <div class="p-1.5 bg-amber-50 border border-amber-100 rounded-lg">
                        <p class="text-[8px] text-amber-700 leading-snug">🟡 Pengeluaran hiburan turun 10% — bagus!</p>
                    </div>
                    <div class="p-1.5 bg-emerald-50 border border-emerald-100 rounded-lg">
                        <p class="text-[8px] text-emerald-700 leading-snug">🟢 Hemat Rp 450.000 dibanding April</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom row --}}
        <div class="grid grid-cols-3 gap-2 flex-1 min-h-0">
            <div class="col-span-2 bg-white rounded-xl border border-slate-100 shadow-sm flex flex-col min-h-0 overflow-hidden">
                <h3 class="text-xs font-bold text-slate-800 px-3 py-2 border-b border-slate-100 shrink-0">Rincian Pengeluaran per Kategori</h3>
                <div class="flex-1 overflow-hidden">
                    <table class="w-full">
                        <thead class="bg-slate-50">
                            <tr class="text-[8px] text-slate-400 uppercase">
                                <th class="px-3 py-1.5 text-left font-semibold">Kategori</th>
                                <th class="px-3 py-1.5 text-left font-semibold">Total</th>
                                <th class="px-3 py-1.5 text-left font-semibold">Persentase</th>
                                <th class="px-3 py-1.5 text-left font-semibold">vs April</th>
                                <th class="px-3 py-1.5 text-left font-semibold">Rata-rata/Hari</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @php
                                $details = [
                                    ['cat' => 'Makanan', 'icon' => '🍔', 'total' => 'Rp 2.080.000', 'pct' => 40, 'color' => 'bg-primary', 'vs' => '+15%', 'vs_color' => 'text-red-500', 'avg' => 'Rp 67.097'],
                                    ['cat' => 'Transportasi', 'icon' => '🚗', 'total' => 'Rp 1.300.000', 'pct' => 25, 'color' => 'bg-sky-500', 'vs' => '-5%', 'vs_color' => 'text-green-500', 'avg' => 'Rp 41.935'],
                                    ['cat' => 'Hiburan', 'icon' => '🎮', 'total' => 'Rp 780.000', 'pct' => 15, 'color' => 'bg-pink-400', 'vs' => '-10%', 'vs_color' => 'text-green-500', 'avg' => 'Rp 25.161'],
                                    ['cat' => 'Belanja', 'icon' => '🛍️', 'total' => 'Rp 520.000', 'pct' => 10, 'color' => 'bg-orange-400', 'vs' => '+8%', 'vs_color' => 'text-red-500', 'avg' => 'Rp 16.774'],
                                    ['cat' => 'Lainnya', 'icon' => '📦', 'total' => 'Rp 520.000', 'pct' => 10, 'color' => 'bg-slate-400', 'vs' => '-3%', 'vs_color' => 'text-green-500', 'avg' => 'Rp 16.774'],
                                ];
                            @endphp
                            @foreach ($details as $d)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-3 py-1.5 text-[10px] font-semibold text-slate-800">{{ $d['icon'] }} {{ $d['cat'] }}</td>
                                <td class="px-3 py-1.5 text-[10px] text-slate-700">{{ $d['total'] }}</td>
                                <td class="px-3 py-1.5">
                                    <div class="flex items-center gap-1.5">
                                        <div class="w-12 h-1 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full {{ $d['color'] }} rounded-full" style="width: {{ $d['pct'] }}%"></div>
                                        </div>
                                        <span class="text-[9px] text-slate-500">{{ $d['pct'] }}%</span>
                                    </div>
                                </td>
                                <td class="px-3 py-1.5 text-[10px] font-semibold {{ $d['vs_color'] }}">{{ $d['vs'] }}</td>
                                <td class="px-3 py-1.5 text-[10px] text-slate-500">{{ $d['avg'] }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col min-h-0">
                <h3 class="text-xs font-bold text-slate-800 mb-2 shrink-0">Kategori dengan Perubahan Terbesar</h3>
                @php
                    $changes = [
                        ['cat' => 'Makanan', 'change' => '+15%', 'up' => true],
                        ['cat' => 'Belanja', 'change' => '+8%', 'up' => true],
                        ['cat' => 'Transportasi', 'change' => '-5%', 'up' => false],
                        ['cat' => 'Lainnya', 'change' => '-3%', 'up' => false],
                        ['cat' => 'Hiburan', 'change' => '-10%', 'up' => false],
                    ];
                @endphp
                <div class="space-y-2 flex-1">
                    @foreach ($changes as $c)
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-medium text-slate-700">{{ $c['cat'] }}</span>
                        <span class="flex items-center gap-1 text-[10px] font-bold {{ $c['up'] ? 'text-red-500' : 'text-green-500' }}">
                            @if ($c['up'])
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            @else
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            @endif
                            {{ $c['change'] }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </main>
</div>

</body>
</html>
