<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.dashboard-head', ['title' => 'Rekomendasi Penghematan — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased">

<div class="flex h-full overflow-hidden">

    @include('partials.dashboard-sidebar', ['activePage' => 'rekomendasi'])

    <main class="flex-1 flex flex-col overflow-hidden p-4 min-w-0">

        {{-- Header --}}
        <div class="flex items-center justify-between shrink-0 mb-2">
            <div>
                <h1 class="text-lg font-extrabold text-slate-900">Rekomendasi Penghematan</h1>
                <p class="text-[11px] text-slate-500">Saran terbaik untuk meningkatkan kondisi keuangan Anda.</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="flex items-center gap-1 px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] text-slate-600">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    1 Mei – 31 Mei 2024
                </button>
                <button class="flex items-center gap-1 px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] text-slate-600">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Unduh Laporan
                </button>
                <button class="relative w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                </button>
                <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-xs font-bold">A</div>
            </div>
        </div>

        {{-- Ringkasan Kondisi --}}
        <div class="shrink-0 mb-2">
            <p class="text-[9px] font-bold text-slate-500 uppercase tracking-wide mb-1.5">Ringkasan Kondisi Anda</p>
            <div class="grid grid-cols-6 gap-1.5">
                <div class="bg-white rounded-xl border border-slate-100 p-2 shadow-sm">
                    <p class="text-[8px] text-slate-400 mb-0.5">Kondisi Keuangan</p>
                    <p class="text-[11px] font-extrabold text-green-600">Sehat</p>
                    <p class="text-[8px] text-slate-500">Skor 82/100</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 p-2 shadow-sm">
                    <p class="text-[8px] text-slate-400 mb-0.5">Total Pemasukan</p>
                    <p class="text-[10px] font-bold text-slate-900">Rp 8.500.000</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 p-2 shadow-sm">
                    <p class="text-[8px] text-slate-400 mb-0.5">Total Pengeluaran</p>
                    <p class="text-[10px] font-bold text-slate-900">Rp 5.200.000</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 p-2 shadow-sm">
                    <p class="text-[8px] text-slate-400 mb-0.5">Saldo Akhir</p>
                    <p class="text-[10px] font-bold text-green-600">Rp 3.300.000</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 p-2 shadow-sm">
                    <p class="text-[8px] text-slate-400 mb-0.5">Rasio Tabungan</p>
                    <p class="text-[10px] font-bold text-slate-900">25%</p>
                    <p class="text-[8px] font-semibold text-green-600">Baik</p>
                </div>
                <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-2 flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-white text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </div>
                    <p class="text-[8px] text-emerald-800 leading-snug font-medium">Kondisi keuangan Anda baik. Pertahankan pola pengeluaran yang sehat!</p>
                </div>
            </div>
        </div>

        {{-- Main 3 columns --}}
        <div class="grid grid-cols-3 gap-2">

            {{-- Left: Rekomendasi Berdasarkan Kondisi --}}
            <section class="bg-white rounded-xl border border-slate-100 shadow-sm flex flex-col p-2.5">
                <h2 class="text-[10px] font-bold text-slate-800 mb-0.5 shrink-0">Rekomendasi Berdasarkan Kondisi Anda</h2>
                <p class="text-[8px] text-slate-500 mb-1.5 shrink-0">Saran personal berdasarkan hasil klasifikasi keuangan.</p>

                <div class="bg-emerald-50 border border-emerald-100 rounded-lg p-2 mb-1.5 shrink-0">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-emerald-600 text-white flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                        </div>
                        <div>
                            <p class="text-[9px] font-extrabold text-emerald-800">Pertahankan & Tingkatkan</p>
                            <p class="text-[7px] text-emerald-700 leading-snug">Kondisi keuangan sehat — fokus tingkatkan tabungan & kurangi pengeluaran non-esensial.</p>
                        </div>
                    </div>
                </div>

                @php
                    $rekomendasi = [
                        ['title' => 'Tingkatkan Tabungan', 'desc' => 'Naikkan rasio tabungan dari 25% menjadi 30% pemasukan.', 'icon' => 'bg-violet-100 text-violet-600', 'path' => 'M5 10l7-7m0 0l7 7m-7-7v18', 'priority' => 'Prioritas Tinggi', 'priority_class' => 'bg-green-100 text-green-700'],
                        ['title' => 'Kontrol Pengeluaran Makanan', 'desc' => 'Batasi pengeluaran makanan maksimal 35% dari total pengeluaran.', 'icon' => 'bg-sky-100 text-sky-600', 'path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'priority' => 'Prioritas Tinggi', 'priority_class' => 'bg-green-100 text-green-700'],
                        ['title' => 'Kurangi Pengeluaran Hiburan', 'desc' => 'Turunkan alokasi hiburan dari 15% menjadi 10%.', 'icon' => 'bg-orange-100 text-orange-600', 'path' => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'priority' => 'Prioritas Sedang', 'priority_class' => 'bg-amber-100 text-amber-700'],
                        ['title' => 'Evaluasi Bulanan', 'desc' => 'Review pengeluaran setiap akhir bulan untuk deteksi dini.', 'icon' => 'bg-pink-100 text-pink-600', 'path' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'priority' => 'Prioritas Rendah', 'priority_class' => 'bg-slate-100 text-slate-600'],
                    ];
                @endphp

                <div class="space-y-1">
                    @foreach ($rekomendasi as $item)
                    <div class="rounded-lg border border-slate-100 p-1.5 bg-slate-50/50">
                        <div class="flex items-start gap-2">
                            <div class="w-6 h-6 rounded-md {{ $item['icon'] }} flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['path'] }}"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[9px] font-extrabold text-slate-900 leading-tight">{{ $item['title'] }}</p>
                                <p class="text-[7px] text-slate-500 leading-tight mt-0.5">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                        <div class="flex justify-end mt-1">
                            <span class="text-[7px] font-bold px-1.5 py-0.5 rounded {{ $item['priority_class'] }}">{{ $item['priority'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>

                <button class="mt-1.5 w-full py-1.5 rounded-lg border border-primary text-primary text-[9px] font-bold shrink-0 hover:bg-primary-light transition">
                    Lihat Tips Lengkap →
                </button>
            </section>

            {{-- Middle: Tips Penghematan Detail --}}
            <section class="bg-white rounded-xl border border-slate-100 shadow-sm flex flex-col p-2.5">
                <h2 class="text-[10px] font-bold text-slate-800 mb-0.5 shrink-0">Tips Penghematan Detail</h2>
                <p class="text-[8px] text-slate-500 mb-1.5 shrink-0">Potensi penghematan berdasarkan pola pengeluaran Anda.</p>

                @php
                    $tips = [
                        ['title' => 'Budget Makanan Harian', 'desc' => 'Masak sendiri 3x seminggu, batasi delivery food.', 'hemat' => 'Rp 260.000', 'color' => 'text-violet-600', 'bg' => 'bg-violet-100', 'path' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                        ['title' => 'Hemat Transportasi', 'desc' => 'Gunakan transportasi umum atau carpooling.', 'hemat' => 'Rp 195.000', 'color' => 'text-sky-600', 'bg' => 'bg-sky-100', 'path' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
                        ['title' => 'Kurangi Hiburan', 'desc' => 'Batasi nonton bioskop & langganan streaming.', 'hemat' => 'Rp 130.000', 'color' => 'text-pink-600', 'bg' => 'bg-pink-100', 'path' => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['title' => 'Hindari Belanja Impulsif', 'desc' => 'Tunggu 24 jam sebelum membeli barang non-esensial.', 'hemat' => 'Rp 104.000', 'color' => 'text-orange-600', 'bg' => 'bg-orange-100', 'path' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z'],
                        ['title' => 'Manfaatkan Promo', 'desc' => 'Gunakan cashback & diskon untuk kebutuhan rutin.', 'hemat' => 'Rp 65.000', 'color' => 'text-emerald-600', 'bg' => 'bg-emerald-100', 'path' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z'],
                        ['title' => 'Tetapkan Target Finansial', 'desc' => 'Buat target tabungan bulanan yang spesifik & terukur.', 'hemat' => 'Rp 46.000', 'color' => 'text-indigo-600', 'bg' => 'bg-indigo-100', 'path' => 'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z'],
                    ];
                @endphp

                <div class="space-y-1">
                    @foreach ($tips as $tip)
                    <div class="flex items-center gap-2 py-1 px-1.5 rounded-lg border border-slate-100">
                        <div class="w-6 h-6 rounded-md {{ $tip['bg'] }} {{ $tip['color'] }} flex items-center justify-center shrink-0">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tip['path'] }}"/></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[9px] font-bold text-slate-900 leading-tight">{{ $tip['title'] }}</p>
                            <p class="text-[7px] text-slate-500 leading-tight">{{ $tip['desc'] }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-[7px] text-slate-400">Potensi Hemat</p>
                            <p class="text-[9px] font-extrabold {{ $tip['color'] }}">{{ $tip['hemat'] }}</p>
                            <p class="text-[7px] text-slate-400">/ bln</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-1.5 bg-primary-light border border-indigo-100 rounded-lg p-2 flex items-center justify-between shrink-0">
                    <p class="text-[9px] font-bold text-slate-800">Total Potensi Penghematan Bulanan</p>
                    <p class="text-[11px] font-extrabold text-primary">Rp 800.000 <span class="text-[8px] font-semibold text-slate-500">/ bln</span></p>
                </div>
            </section>

            {{-- Right: Rencana Aksi & Simulasi --}}
            <section class="flex flex-col gap-1.5">

                {{-- Rencana Aksi 30 Hari --}}
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-2.5 flex flex-col">
                    <h2 class="text-[10px] font-bold text-slate-800 mb-0.5 shrink-0">Rencana Aksi 30 Hari</h2>
                    <p class="text-[8px] text-slate-500 mb-1.5 shrink-0">Langkah-langkah praktis untuk diterapkan minggu ini.</p>

                    @php
                        $weeks = [
                            ['label' => 'Minggu 1', 'task' => 'Catat semua pengeluaran harian & identifikasi pemborosan.', 'done' => true],
                            ['label' => 'Minggu 2', 'task' => 'Terapkan budget makanan harian Rp 70.000.', 'done' => false],
                            ['label' => 'Minggu 3', 'task' => 'Kurangi 2x delivery food & hiburan mingguan.', 'done' => false],
                            ['label' => 'Minggu 4', 'task' => 'Evaluasi hasil & sesuaikan target tabungan.', 'done' => false],
                        ];
                    @endphp

                    <div class="space-y-0">
                        @foreach ($weeks as $i => $week)
                        <div class="flex gap-2">
                            <div class="flex flex-col items-center shrink-0">
                                <div class="w-5 h-5 rounded-full {{ $week['done'] ? 'bg-primary text-white' : 'bg-slate-100 text-slate-400' }} flex items-center justify-center text-[7px] font-bold">
                                    @if ($week['done'])
                                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @else
                                    {{ $i + 1 }}
                                    @endif
                                </div>
                                @if ($i < count($weeks) - 1)
                                <div class="w-0.5 flex-1 bg-slate-200 my-0.5 min-h-[16px]"></div>
                                @endif
                            </div>
                            <div class="pb-2 flex-1">
                                <p class="text-[9px] font-extrabold text-slate-800">{{ $week['label'] }}</p>
                                <p class="text-[7px] text-slate-500 leading-snug mt-0.5">{{ $week['task'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Simulasi Kondisi --}}
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-2.5 shrink-0">
                    <h2 class="text-[10px] font-bold text-slate-800 mb-0.5">Simulasi Kondisi 6 Bulan</h2>
                    <p class="text-[8px] text-slate-500 mb-1.5">Proyeksi jika rekomendasi diterapkan secara konsisten.</p>

                    <div class="grid grid-cols-2 gap-1.5 mb-1.5">
                        <div class="bg-slate-50 rounded-lg p-1.5 border border-slate-100">
                            <p class="text-[7px] text-slate-400 mb-0.5">Kondisi Saat Ini</p>
                            <p class="text-[8px] text-slate-600">Saldo Akhir</p>
                            <p class="text-[10px] font-bold text-slate-900">Rp 3.300.000</p>
                            <p class="text-[8px] text-slate-600 mt-1">Rasio Tabungan</p>
                            <p class="text-[10px] font-bold text-slate-900">25%</p>
                        </div>
                        <div class="bg-emerald-50 rounded-lg p-1.5 border border-emerald-100">
                            <p class="text-[7px] text-emerald-600 mb-0.5">Proyeksi 6 Bulan</p>
                            <p class="text-[8px] text-emerald-700">Saldo Akhir</p>
                            <p class="text-[10px] font-bold text-emerald-700">Rp 5.100.000</p>
                            <p class="text-[8px] text-emerald-700 mt-1">Rasio Tabungan</p>
                            <p class="text-[10px] font-bold text-emerald-700">35%</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between bg-emerald-50 border border-emerald-100 rounded-lg px-2 py-1.5 mb-1.5">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                            <p class="text-[8px] font-semibold text-emerald-800">Peningkatan Saldo</p>
                        </div>
                        <p class="text-[10px] font-extrabold text-emerald-600">+Rp 1.800.000</p>
                    </div>

                    <button class="w-full py-2 rounded-lg bg-primary hover:bg-primary-dark text-white text-[10px] font-bold flex items-center justify-center gap-1.5 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Terapkan Rekomendasi Sekarang
                    </button>
                </div>
            </section>
        </div>

        {{-- Footer disclaimer --}}
        <div class="shrink-0 mt-2 bg-sky-50 border border-sky-100 rounded-xl px-3 py-1.5 flex items-center gap-2">
            <svg class="w-3.5 h-3.5 text-sky-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000 18z"/></svg>
            <p class="text-[8px] text-sky-800 leading-snug">Rekomendasi ini dihasilkan berdasarkan analisis data pengeluaran Anda dan model Random Forest. Hasil simulasi bersifat estimasi dan dapat bervariasi.</p>
        </div>

    </main>
</div>

</body>
</html>
