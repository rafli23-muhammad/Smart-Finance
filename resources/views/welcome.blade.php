<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.landing-head', ['title' => 'Smart Finance — Kelola Keuangan Mahasiswa'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased flex flex-col">

    {{-- Background blobs --}}
    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="blob-top absolute -top-32 -right-32 w-[600px] h-[600px] rounded-full"></div>
        <div class="blob-bottom absolute -bottom-48 -left-48 w-[500px] h-[500px] rounded-full"></div>
    </div>

    @include('partials.navbar', ['active' => 'home'])

    {{-- Hero --}}
    <main class="flex-1 min-h-0 max-w-7xl mx-auto w-full px-6 flex items-center">
        <div class="grid lg:grid-cols-2 gap-6 lg:gap-8 items-center w-full">

            {{-- Left content --}}
            <div class="space-y-4">
                <span class="inline-block px-3 py-1 text-[10px] font-semibold text-primary bg-primary-light rounded-full">
                    Smart Financial Management System
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold leading-tight text-slate-900">
                    Kelola Keuangan<br>
                    Mahasiswa dengan<br>
                    <span class="text-primary">Lebih Cerdas</span>
                </h1>

                <p class="text-sm text-slate-500 leading-relaxed max-w-lg">
                    Kelola keuanganmu dengan mudah, analisis pengeluaran, klasifikasi kondisi keuangan menggunakan Random Forest, dan dapatkan rekomendasi penghematan terbaik.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="/login" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white bg-primary rounded-xl hover:bg-primary-dark transition shadow-lg shadow-indigo-200">
                        Mulai Sekarang
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="/how-it-works" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-primary border-2 border-primary rounded-xl hover:bg-primary-light transition">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        Pelajari Fitur
                    </a>
                </div>

                <div class="flex flex-wrap gap-6 pt-1">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-light flex items-center justify-center">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-base font-bold text-slate-900">1.000+</p>
                            <p class="text-xs text-slate-500">Pengguna Aktif</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-light flex items-center justify-center">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </div>
                        <div>
                            <p class="text-base font-bold text-slate-900">95%</p>
                            <p class="text-xs text-slate-500">Akurasi Analisis</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-primary-light flex items-center justify-center">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <div>
                            <p class="text-base font-bold text-slate-900">10.000+</p>
                            <p class="text-xs text-slate-500">Transaksi Diproses</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dashboard mockup --}}
            <div class="relative scale-[0.85] lg:scale-[0.92] origin-center">
                <div class="bg-white rounded-2xl shadow-2xl shadow-slate-200/80 border border-slate-100 overflow-hidden">
                    <div class="flex">

                        {{-- Sidebar --}}
                        <aside class="hidden sm:flex flex-col w-44 bg-slate-50 border-r border-slate-100 p-4 shrink-0">
                            <div class="flex items-center gap-2 mb-6">
                                <div class="w-7 h-7 bg-primary rounded-md flex items-center justify-center">
                                    <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                </div>
                                <span class="text-xs font-bold text-slate-800">Smart Finance</span>
                            </div>
                            <nav class="flex-1 space-y-1 text-[11px]">
                                <a href="#" class="flex items-center gap-2 px-3 py-2 rounded-lg bg-primary text-white font-medium">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                    Dashboard
                                </a>
                                @foreach(['Transaksi','Analisis','Klasifikasi','Rekomendasi','Pengaturan'] as $item)
                                <a href="#" class="flex items-center gap-2 px-3 py-2 rounded-lg text-slate-500 hover:bg-slate-100">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    {{ $item }}
                                </a>
                                @endforeach
                            </nav>
                            <a href="#" class="flex items-center gap-2 px-3 py-2 text-[11px] text-slate-400 mt-4">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                Logout
                            </a>
                        </aside>

                        {{-- Main dashboard --}}
                        <div class="flex-1 p-4 sm:p-5 min-w-0">
                            {{-- Header --}}
                            <div class="flex items-center justify-between mb-4">
                                <h2 class="text-sm font-bold text-slate-800">Dashboard</h2>
                                <div class="flex items-center gap-3">
                                    <button class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                                    </button>
                                    <div class="flex items-center gap-2">
                                        <img src="https://i.pravatar.cc/80?img=47" alt="Adela Parkson" class="w-8 h-8 rounded-full object-cover">
                                        <div class="hidden md:block">
                                            <p class="text-[11px] font-semibold text-slate-800 leading-tight">Adela Parkson</p>
                                            <p class="text-[10px] text-slate-400">Mahasiswa</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Summary cards --}}
                            <div class="grid grid-cols-2 xl:grid-cols-4 gap-2.5 mb-4">
                                <div class="bg-slate-50 rounded-xl p-3">
                                    <p class="text-[9px] text-slate-400 mb-0.5">Total Pemasukan</p>
                                    <p class="text-[11px] font-bold text-slate-800">Rp 8.500.000</p>
                                    <p class="text-[9px] text-green-500 font-medium mt-0.5">+12.9% vs bulan lalu</p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3">
                                    <p class="text-[9px] text-slate-400 mb-0.5">Total Pengeluaran</p>
                                    <p class="text-[11px] font-bold text-slate-800">Rp 5.200.000</p>
                                    <p class="text-[9px] text-red-500 font-medium mt-0.5">-8.3% vs bulan lalu</p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3">
                                    <p class="text-[9px] text-slate-400 mb-0.5">Saldo</p>
                                    <p class="text-[11px] font-bold text-slate-800">Rp 3.300.000</p>
                                    <p class="text-[9px] text-green-500 font-medium mt-0.5">+20.8% vs bulan lalu</p>
                                </div>
                                <div class="bg-slate-50 rounded-xl p-3">
                                    <p class="text-[9px] text-slate-400 mb-0.5">Status Keuangan</p>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        <span class="text-sm font-bold text-green-500">Sehat</span>
                                    </div>
                                </div>
                            </div>

                            {{-- Charts row --}}
                            <div class="grid md:grid-cols-5 gap-2.5">
                                {{-- Line chart --}}
                                <div class="md:col-span-3 bg-slate-50 rounded-xl p-3">
                                    <p class="text-[10px] font-semibold text-slate-700 mb-2">Tren Keuangan</p>
                                    <svg viewBox="0 0 320 100" class="w-full h-24">
                                        <defs>
                                            <linearGradient id="incomeGrad" x1="0" y1="0" x2="0" y2="1">
                                                <stop offset="0%" stop-color="#6366F1" stop-opacity="0.2"/>
                                                <stop offset="100%" stop-color="#6366F1" stop-opacity="0"/>
                                            </linearGradient>
                                        </defs>
                                        <path d="M0,70 L53,55 L107,60 L160,35 L213,45 L267,25 L320,30 L320,100 L0,100 Z" fill="url(#incomeGrad)"/>
                                        <polyline points="0,70 53,55 107,60 160,35 213,45 267,25 320,30" fill="none" stroke="#6366F1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <polyline points="0,80 53,75 107,78 160,65 213,70 267,55 320,60" fill="none" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        @foreach(['Sep','Okt','Nov','Des','Jan','Feb','Mar'] as $i => $month)
                                        <text x="{{ $i * 53 }}" y="98" font-size="7" fill="#94A3B8" text-anchor="middle">{{ $month }}</text>
                                        @endforeach
                                    </svg>
                                    <div class="flex gap-4 mt-1">
                                        <span class="flex items-center gap-1 text-[8px] text-slate-500"><span class="w-2 h-2 rounded-full bg-primary"></span> Pemasukan</span>
                                        <span class="flex items-center gap-1 text-[8px] text-slate-500"><span class="w-2 h-2 rounded-full bg-sky-400"></span> Pengeluaran</span>
                                    </div>
                                </div>

                                {{-- Donut chart --}}
                                <div class="md:col-span-2 bg-slate-50 rounded-xl p-3">
                                    <p class="text-[10px] font-semibold text-slate-700 mb-2">Pengeluaran per Kategori</p>
                                    <div class="flex items-center gap-3">
                                        <svg viewBox="0 0 36 36" class="w-16 h-16 shrink-0 -rotate-90">
                                            <circle cx="18" cy="18" r="14" fill="none" stroke="#E2E8F0" stroke-width="5"/>
                                            <circle cx="18" cy="18" r="14" fill="none" stroke="#6366F1" stroke-width="5" stroke-dasharray="35.2 52.8" stroke-dashoffset="0"/>
                                            <circle cx="18" cy="18" r="14" fill="none" stroke="#38BDF8" stroke-width="5" stroke-dasharray="22 66" stroke-dashoffset="-35.2"/>
                                            <circle cx="18" cy="18" r="14" fill="none" stroke="#A78BFA" stroke-width="5" stroke-dasharray="13.2 74.8" stroke-dashoffset="-57.2"/>
                                            <circle cx="18" cy="18" r="14" fill="none" stroke="#F472B6" stroke-width="5" stroke-dasharray="8.8 79.2" stroke-dashoffset="-70.4"/>
                                            <circle cx="18" cy="18" r="14" fill="none" stroke="#94A3B8" stroke-width="5" stroke-dasharray="8.8 79.2" stroke-dashoffset="-79.2"/>
                                        </svg>
                                        <div class="space-y-0.5 text-[8px] text-slate-500">
                                            <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-primary mr-1"></span>Makanan 40%</p>
                                            <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-sky-400 mr-1"></span>Transportasi 25%</p>
                                            <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-violet-400 mr-1"></span>Hiburan 15%</p>
                                            <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-pink-400 mr-1"></span>Belanja 10%</p>
                                            <p><span class="inline-block w-1.5 h-1.5 rounded-full bg-slate-400 mr-1"></span>Lainnya 10%</p>
                                        </div>
                                    </div>
                                    <a href="#" class="inline-flex items-center gap-1 text-[9px] font-semibold text-primary mt-2">
                                        Lihat Detail
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
