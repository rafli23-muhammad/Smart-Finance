<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.landing-head', ['title' => 'Tentang Sistem — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased flex flex-col">

    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="blob-top absolute -top-32 -right-32 w-[600px] h-[600px] rounded-full"></div>
        <div class="blob-bottom absolute -bottom-48 -left-48 w-[500px] h-[500px] rounded-full"></div>
    </div>

    @include('partials.navbar', ['active' => 'about'])

    <main class="flex-1 min-h-0 max-w-7xl mx-auto w-full px-6 flex flex-col justify-center gap-6">

        <div class="grid lg:grid-cols-2 gap-8 items-center">
            <div>
                <p class="text-[10px] font-bold tracking-widest text-primary uppercase mb-2">Tentang Sistem</p>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight mb-3">
                    Untuk Mahasiswa,<br>Oleh Teknologi
                </h1>
                <p class="text-sm text-slate-500 leading-relaxed max-w-lg">
                    Smart Financial Management System dirancang khusus untuk membantu mahasiswa mengelola keuangan secara cerdas dengan memanfaatkan teknologi Machine Learning.
                </p>
            </div>

            @php
                $highlights = [
                    [
                        'label' => 'Mudah Digunakan',
                        'icon_bg' => 'bg-violet-100',
                        'icon_color' => 'text-violet-600',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
                    ],
                    [
                        'label' => 'Akurat & Terpercaya',
                        'icon_bg' => 'bg-emerald-100',
                        'icon_color' => 'text-emerald-600',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
                    ],
                    [
                        'label' => 'Berbasis AI',
                        'icon_bg' => 'bg-indigo-100',
                        'icon_color' => 'text-indigo-600',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
                    ],
                    [
                        'label' => 'Privasi Terjamin',
                        'icon_bg' => 'bg-sky-100',
                        'icon_color' => 'text-sky-600',
                        'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>',
                    ],
                ];
            @endphp

            <div class="grid grid-cols-4 gap-4">
                @foreach ($highlights as $item)
                <div class="text-center">
                    <div class="w-12 h-12 {{ $item['icon_bg'] }} rounded-full flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 {{ $item['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $item['icon'] !!}
                        </svg>
                    </div>
                    <p class="text-[10px] font-semibold text-slate-800 leading-snug">{{ $item['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>

        <div class="cta-gradient rounded-2xl overflow-hidden shadow-xl shadow-indigo-200/50">
            <div class="flex flex-col lg:flex-row items-center gap-4 p-5 lg:p-6">
                <div class="shrink-0 flex justify-center lg:justify-start">
                    <img
                        src="https://illustrations.popsy.co/violet/work-from-home.svg"
                        alt="Mahasiswa menggunakan Smart Finance"
                        class="w-36 lg:w-44 h-auto drop-shadow-lg"
                    >
                </div>

                <div class="flex-1 text-center lg:text-left">
                    <h2 class="text-lg sm:text-xl font-extrabold text-white leading-tight mb-1">
                        Siap Mengelola Keuangan dengan Lebih Baik?
                    </h2>
                    <p class="text-xs sm:text-sm text-indigo-100 leading-relaxed max-w-md mx-auto lg:mx-0">
                        Bergabunglah dengan ribuan mahasiswa yang sudah merasakan manfaat Smart Finance sekarang juga!
                    </p>
                </div>

                <div class="shrink-0 flex justify-center lg:justify-end">
                    <a href="/register" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-bold text-primary bg-white rounded-xl hover:bg-indigo-50 transition shadow-lg whitespace-nowrap">
                        Daftar Sekarang
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
