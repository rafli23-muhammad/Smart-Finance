<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.dashboard-head', ['title' => 'Klasifikasi Keuangan — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased">

<div class="flex h-full overflow-hidden">

    @include('partials.dashboard-sidebar', ['activePage' => 'klasifikasi'])

    <main class="flex-1 flex flex-col overflow-hidden p-4 min-w-0">

        {{-- Header --}}
        <div class="flex items-center justify-between shrink-0 mb-3">
            <div>
                <h1 class="text-lg font-extrabold text-slate-900">Klasifikasi Keuangan</h1>
                <p class="text-[11px] text-slate-500">Klasifikasi kondisi keuangan menggunakan algoritma Random Forest.</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="flex items-center gap-1 px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] text-slate-600">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    1 Mei – 31 Mei 2024
                </button>
                <button class="flex items-center gap-1 px-2.5 py-1.5 bg-white border border-slate-200 rounded-lg text-[10px] text-slate-600">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Riwayat Analisis
                </button>
                <button class="relative w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                </button>
                <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-xs font-bold">A</div>
            </div>
        </div>

        <div class="grid grid-cols-5 gap-3">

            {{-- Input panel --}}
            <section class="col-span-2 flex flex-col gap-2">
                <div class="bg-white rounded-xl border border-slate-100 p-3 shadow-sm flex flex-col">
                    <div class="flex items-start justify-between gap-2 mb-1.5 shrink-0">
                        <div>
                            <h2 class="text-xs font-bold text-slate-800">Input Fitur Keuangan</h2>
                            <p class="text-[9px] text-slate-500 mt-0.5">Masukkan atau gunakan data otomatis dari periode yang dipilih.</p>
                        </div>
                        <div class="flex rounded-lg border border-slate-200 bg-slate-50 p-0.5 text-[8px] font-semibold shrink-0">
                            <button class="px-2 py-1 rounded-md bg-white text-primary shadow-sm">Gunakan Data Otomatis</button>
                            <button class="px-2 py-1 rounded-md text-slate-500">Input Manual</button>
                        </div>
                    </div>

                    @php
                        $features = [
                            ['label' => 'Total Pemasukan', 'desc' => 'Total seluruh pemasukan Anda', 'value' => 'Rp 8.500.000', 'color' => 'text-slate-900', 'icon' => 'M7 11l5-5m0 0l5 5m-5-5v12'],
                            ['label' => 'Total Pengeluaran', 'desc' => 'Total seluruh pengeluaran Anda', 'value' => 'Rp 5.200.000', 'color' => 'text-slate-900', 'icon' => 'M17 13l-5 5m0 0l-5-5m5 5V6'],
                            ['label' => 'Saldo Akhir', 'desc' => 'Pemasukan − Pengeluaran', 'value' => 'Rp 3.300.000', 'color' => 'text-green-600', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2z'],
                            ['label' => 'Persentase Tabungan', 'desc' => 'Tabungan / Pemasukan × 100%', 'value' => '25%', 'color' => 'text-slate-900', 'icon' => 'M5 13l4 4L19 7'],
                            ['label' => 'Persentase Makanan', 'desc' => 'Pengeluaran Makanan / Pengeluaran × 100%', 'value' => '40%', 'color' => 'text-slate-900', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                            ['label' => 'Persentase Hiburan', 'desc' => 'Pengeluaran Hiburan / Pengeluaran × 100%', 'value' => '15%', 'color' => 'text-slate-900', 'icon' => 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['label' => 'Persentase Transportasi', 'desc' => 'Pengeluaran Transportasi / Pengeluaran × 100%', 'value' => '25%', 'color' => 'text-slate-900', 'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
                            ['label' => 'Persentase Belanja', 'desc' => 'Pengeluaran Belanja / Pengeluaran × 100%', 'value' => '10%', 'color' => 'text-slate-900', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l-1 12H6L5 9z'],
                        ];
                    @endphp

                    <div class="space-y-1">
                        @foreach ($features as $feature)
                        <div class="flex items-center gap-2 py-1 px-2 rounded-lg border border-slate-100 bg-slate-50/50">
                            <div class="w-6 h-6 rounded-md bg-primary-light text-primary flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $feature['icon'] }}"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[9px] font-bold text-slate-900 truncate leading-tight">{{ $feature['label'] }}</p>
                                <p class="text-[7px] text-slate-500 truncate leading-tight">{{ $feature['desc'] }}</p>
                            </div>
                            <p class="text-[9px] font-extrabold {{ $feature['color'] }} shrink-0">{{ $feature['value'] }}</p>
                        </div>
                        @endforeach
                    </div>

                    <button class="mt-1.5 w-full py-1.5 rounded-lg bg-primary hover:bg-primary-dark text-white text-[10px] font-bold flex items-center justify-center gap-1.5 shrink-0 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        Analisis Sekarang
                    </button>
                </div>

                <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-2.5 flex items-center gap-2 shrink-0">
                    <div class="w-6 h-6 rounded-lg bg-white text-primary flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M12 21a9 9 0 100-18 9 9 0 000 18z"/></svg>
                    </div>
                    <div>
                        <p class="text-[9px] font-bold text-slate-900">Algoritma: Random Forest Classifier</p>
                        <p class="text-[8px] text-slate-500 mt-0.5">Model dilatih dengan data mahasiswa — akurasi hingga 95%.</p>
                    </div>
                </div>
            </section>

            {{-- Result and recommendation panel --}}
            <section class="col-span-3 flex flex-col gap-2">
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm overflow-hidden shrink-0">
                    <div class="p-3 border-b border-slate-100 bg-gradient-to-br from-emerald-50/70 via-white to-sky-50/60">
                        <h2 class="text-xs font-bold text-slate-800">Hasil Klasifikasi</h2>
                        <p class="text-[9px] text-slate-500 mt-0.5">Kondisi keuangan Anda berdasarkan analisis data.</p>

                        <div class="flex items-center gap-4 mt-3">
                            <div class="relative w-24 h-24 rounded-full bg-emerald-100 flex items-center justify-center shrink-0">
                                <svg class="absolute inset-0 w-full h-full -rotate-90" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="52" fill="none" stroke="#DCFCE7" stroke-width="9"/>
                                    <circle cx="60" cy="60" r="52" fill="none" stroke="#34D399" stroke-width="9" stroke-linecap="round" stroke-dasharray="268 327"/>
                                </svg>
                                <div class="w-12 h-12 rounded-2xl bg-green-600 text-white flex items-center justify-center shadow-lg shadow-green-200">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </div>
                            <div>
                                <p class="text-[10px] font-semibold text-slate-600">Kondisi Keuangan Anda</p>
                                <p class="text-2xl font-extrabold text-green-600 leading-tight mt-0.5">Sehat</p>
                                <p class="text-[10px] text-slate-600 mt-1 max-w-sm leading-relaxed">Anda memiliki kondisi keuangan yang baik. Pertahankan dan tingkatkan kebiasaan finansial Anda.</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-3">
                        <div class="flex items-center justify-between mb-1.5">
                            <p class="text-[10px] font-semibold text-slate-700">Skor Keuangan</p>
                            <p class="text-[10px] font-extrabold text-green-700">82 <span class="text-slate-500 font-semibold">/ 100</span></p>
                        </div>
                        <div class="h-1.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full w-[82%] bg-emerald-400 rounded-full"></div>
                        </div>
                        <div class="flex justify-between text-[8px] text-slate-500 mt-1">
                            <span>0 (Buruk)</span>
                            <span>100 (Sangat Baik)</span>
                        </div>

                        @php
                            $scoreBands = [
                                ['label' => 'Sangat Sehat', 'range' => '85 – 100', 'class' => 'bg-emerald-50 text-emerald-700'],
                                ['label' => 'Sehat', 'range' => '70 – 84', 'class' => 'bg-green-50 text-green-700 ring-1 ring-green-300'],
                                ['label' => 'Cukup', 'range' => '50 – 69', 'class' => 'bg-amber-50 text-amber-700'],
                                ['label' => 'Kurang Sehat', 'range' => '0 – 49', 'class' => 'bg-red-50 text-red-600'],
                            ];
                        @endphp
                        <div class="grid grid-cols-4 gap-1.5 mt-3">
                            @foreach ($scoreBands as $band)
                            <div class="rounded-lg p-2 text-center {{ $band['class'] }}">
                                <p class="text-[9px] font-extrabold">{{ $band['label'] }}</p>
                                <p class="text-[8px] font-semibold mt-0.5">{{ $band['range'] }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-100 shadow-sm flex flex-col">
                    <div class="px-3 pt-3 pb-1.5 shrink-0">
                        <h2 class="text-xs font-bold text-slate-800">Rekomendasi untuk Anda</h2>
                        <p class="text-[9px] text-slate-500 mt-0.5">Saran berdasarkan hasil klasifikasi dan pola pengeluaran Anda.</p>
                    </div>

                    @php
                        $recommendations = [
                            ['title' => 'Pertahankan Pola Pengeluaran', 'desc' => 'Pola pengeluaran Anda sudah baik. Pertahankan alokasi pada kebutuhan penting.', 'class' => 'bg-emerald-50 border-emerald-100 text-emerald-600', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                            ['title' => 'Tingkatkan Tabungan', 'desc' => 'Rasio tabungan Anda sudah bagus. Coba tingkatkan hingga 30% dari pemasukan.', 'class' => 'bg-sky-50 border-sky-100 text-sky-600', 'icon' => 'M5 10l7-7m0 0l7 7m-7-7v18'],
                            ['title' => 'Kontrol Pengeluaran Hiburan', 'desc' => 'Pengeluaran hiburan cukup tinggi. Batasi maksimal 10% dari total pengeluaran.', 'class' => 'bg-violet-50 border-violet-100 text-violet-600', 'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z'],
                            ['title' => 'Evaluasi Pengeluaran Bulanan', 'desc' => 'Lakukan evaluasi rutin setiap bulan untuk menjaga kesehatan keuangan Anda.', 'class' => 'bg-orange-50 border-orange-100 text-orange-600', 'icon' => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6'],
                        ];
                    @endphp

                    <div class="px-3 pb-1.5 space-y-1">
                        @foreach ($recommendations as $item)
                        <div class="flex items-center gap-2 rounded-lg border py-1 px-2 {{ $item['class'] }}">
                            <div class="w-6 h-6 rounded-md bg-white/70 flex items-center justify-center shrink-0">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[9px] font-extrabold text-slate-900 leading-tight">{{ $item['title'] }}</p>
                                <p class="text-[7px] text-slate-600 leading-tight">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="px-3 py-2 bg-slate-50/70 border-t border-slate-100 flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-1.5 text-[8px] text-slate-500">
                            <svg class="w-3 h-3 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Analisis terakhir: 31 Mei 2024, 10:30 WIB
                        </div>
                        <div class="flex items-center gap-1.5 text-[8px] text-slate-500">
                            <span>ID Analisis: #KS-240531-1030</span>
                            <button class="w-5 h-5 rounded-md border border-slate-200 bg-white flex items-center justify-center text-slate-500 hover:bg-slate-50 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </div>

    </main>
</div>

</body>
</html>
