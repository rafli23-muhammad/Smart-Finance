<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.landing-head', ['title' => 'Cara Kerja — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased flex flex-col">

    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="blob-top absolute -top-32 -right-32 w-[600px] h-[600px] rounded-full"></div>
        <div class="blob-bottom absolute -bottom-48 -left-48 w-[500px] h-[500px] rounded-full"></div>
    </div>

    @include('partials.navbar', ['active' => 'how-it-works'])

    <main class="flex-1 min-h-0 max-w-7xl mx-auto w-full px-6 flex flex-col justify-center">
        <div class="text-center max-w-3xl mx-auto mb-8">
            <p class="text-[10px] font-bold tracking-widest text-primary uppercase mb-2">Cara Kerja Sistem</p>
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 leading-tight">
                Bagaimana Smart Finance Bekerja?
            </h1>
        </div>

        @php
            $steps = [
                [
                    'num' => '1',
                    'num_bg' => 'bg-violet-100',
                    'num_color' => 'text-violet-600',
                    'icon_bg' => 'bg-violet-50',
                    'icon_color' => 'text-violet-500',
                    'title' => 'Input Transaksi',
                    'desc' => 'Catat pemasukan dan pengeluaran harianmu dengan mudah.',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 0h4"/>',
                ],
                [
                    'num' => '2',
                    'num_bg' => 'bg-sky-100',
                    'num_color' => 'text-sky-600',
                    'icon_bg' => 'bg-sky-50',
                    'icon_color' => 'text-sky-500',
                    'title' => 'Analisis Data',
                    'desc' => 'Sistem menganalisis pola pengeluaran dan arus keuanganmu.',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
                ],
                [
                    'num' => '3',
                    'num_bg' => 'bg-indigo-100',
                    'num_color' => 'text-indigo-600',
                    'icon_bg' => 'bg-indigo-50',
                    'icon_color' => 'text-indigo-500',
                    'title' => 'Klasifikasi (Random Forest)',
                    'desc' => 'Algoritma Random Forest mengklasifikasikan kondisi keuanganmu.',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3c-2.2 0-4 1.8-4 4 0 .9.3 1.7.8 2.4-1.1.7-1.8 1.9-1.8 3.3 0 2.2 1.8 4 4 4s4-1.8 4-4c0-1.4-.7-2.6-1.8-3.3.5-.7.8-1.5.8-2.4 0-2.2-1.8-4-4-4z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 18v2m6-2v2"/>',
                ],
                [
                    'num' => '4',
                    'num_bg' => 'bg-emerald-100',
                    'num_color' => 'text-emerald-600',
                    'icon_bg' => 'bg-emerald-50',
                    'icon_color' => 'text-emerald-500',
                    'title' => 'Rekomendasi Penghematan',
                    'desc' => 'Dapatkan rekomendasi terbaik untuk memperbaiki dan meningkatkan kondisi keuanganmu.',
                    'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>',
                ],
            ];
        @endphp

        <div class="flex flex-col lg:flex-row items-stretch gap-3">
            @foreach ($steps as $index => $step)
            <div class="flex items-center flex-1 min-w-0">
                <div class="bg-white rounded-xl border border-slate-100 shadow-sm p-4 flex-1 h-full">
                    <div class="flex items-start gap-3">
                        <div class="flex flex-col items-center gap-2 shrink-0">
                            <span class="w-6 h-6 {{ $step['num_bg'] }} {{ $step['num_color'] }} rounded-full flex items-center justify-center text-[10px] font-bold">{{ $step['num'] }}</span>
                            <div class="w-10 h-10 {{ $step['icon_bg'] }} rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 {{ $step['icon_color'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    {!! $step['icon'] !!}
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-xs font-bold text-slate-900 mb-1">{{ $step['title'] }}</h3>
                            <p class="text-[10px] text-slate-500 leading-relaxed">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                </div>

                @if ($index < count($steps) - 1)
                <div class="hidden lg:flex items-center justify-center px-1 shrink-0">
                    <svg class="w-4 h-4 text-primary/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </main>
</body>
</html>
