<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.landing-head', ['title' => 'Fitur Utama — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased flex flex-col">

    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="blob-top absolute -top-32 -right-32 w-[600px] h-[600px] rounded-full"></div>
        <div class="blob-bottom absolute -bottom-48 -left-48 w-[500px] h-[500px] rounded-full"></div>
    </div>

    @include('partials.navbar', ['active' => 'features'])

    <main class="flex-1 min-h-0 max-w-7xl mx-auto w-full px-6 flex flex-col justify-center">
        <div class="text-center max-w-3xl mx-auto mb-6">
            <p class="text-[10px] font-bold tracking-widest text-primary uppercase mb-2">Fitur Utama</p>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight mb-2">
                Semua yang Kamu Butuhkan dalam Satu Sistem
            </h1>
            <p class="text-sm text-slate-500 leading-relaxed">
                Fitur lengkap untuk membantu kamu mengelola keuangan secara cerdas dan terarah.
            </p>
        </div>

        @php
            $features = [
                [
                    'title' => 'Pencatatan Keuangan',
                    'desc' => 'Catat setiap pemasukan dan pengeluaran dengan mudah dan cepat.',
                    'icon_bg' => 'bg-violet-100',
                    'icon_color' => 'text-violet-600',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>',
                ],
                [
                    'title' => 'Dashboard Cashflow',
                    'desc' => 'Pantau arus keuanganmu secara real-time dengan grafik yang informatif.',
                    'icon_bg' => 'bg-sky-100',
                    'icon_color' => 'text-sky-600',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
                ],
                [
                    'title' => 'Analisis Pengeluaran',
                    'desc' => 'Analisis kategori dan tren pengeluaran untuk kontrol keuangan yang lebih baik.',
                    'icon_bg' => 'bg-indigo-100',
                    'icon_color' => 'text-indigo-600',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>',
                ],
                [
                    'title' => 'Klasifikasi Keuangan',
                    'desc' => 'Klasifikasi kondisi keuangan menggunakan algoritma Random Forest.',
                    'icon_bg' => 'bg-purple-100',
                    'icon_color' => 'text-purple-600',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                ],
                [
                    'title' => 'Rekomendasi Hemat',
                    'desc' => 'Dapatkan rekomendasi penghematan sesuai kondisi keuanganmu.',
                    'icon_bg' => 'bg-amber-100',
                    'icon_color' => 'text-amber-600',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>',
                ],
                [
                    'title' => 'Keamanan Data',
                    'desc' => 'Data keuanganmu aman dengan enkripsi dan privasi terjamin.',
                    'icon_bg' => 'bg-emerald-100',
                    'icon_color' => 'text-emerald-600',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                ],
            ];
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3">
            @foreach ($features as $feature)
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 text-center">
                <div class="w-11 h-11 {{ $feature['icon_bg'] }} rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-5 h-5 {{ $feature['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        {!! $feature['icon'] !!}
                    </svg>
                </div>
                <h3 class="text-xs font-bold text-slate-900 mb-1.5">{{ $feature['title'] }}</h3>
                <p class="text-[10px] text-slate-500 leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </main>
</body>
</html>
