<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.dashboard-head', ['title' => 'Pengaturan — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased">

<div class="flex h-full overflow-hidden">

    @include('partials.dashboard-sidebar', ['activePage' => 'pengaturan'])

    <main class="flex-1 flex flex-col overflow-hidden p-4 min-w-0">

        {{-- Header --}}
        <div class="flex items-center justify-between shrink-0 mb-2">
            <div>
                <h1 class="text-lg font-extrabold text-slate-900">Pengaturan</h1>
                <p class="text-[11px] text-slate-500">Kelola profil, keamanan, dan data akun Anda.</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="relative w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                </button>
                <div class="w-8 h-8 bg-primary rounded-full flex items-center justify-center text-white text-xs font-bold">A</div>
            </div>
        </div>

        <div class="flex gap-2 items-start">

            {{-- Sidebar nav --}}
            <aside class="w-40 shrink-0 bg-white rounded-xl border border-slate-100 shadow-sm p-1.5">
                @php
                    $nav = [
                        ['label' => 'Profil Akun', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'active' => true],
                        ['label' => 'Keamanan', 'icon' => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
                        ['label' => 'Privasi & Data', 'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
                    ];
                @endphp
                <nav class="space-y-0.5">
                    @foreach ($nav as $item)
                    <button class="w-full flex items-center gap-2 px-2 py-1.5 rounded-lg text-left text-[10px] font-semibold transition {{ ($item['active'] ?? false) ? 'bg-primary text-white' : 'text-slate-600 hover:bg-slate-50' }}">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
                        {{ $item['label'] }}
                    </button>
                    @endforeach
                </nav>
            </aside>

            {{-- Main content --}}
            <div class="flex-1 grid grid-cols-2 gap-2">

                {{-- Profil Akun --}}
                <section class="bg-white rounded-xl border border-slate-100 shadow-sm p-2.5">
                    <h2 class="text-xs font-bold text-slate-800">Profil Akun</h2>
                    <p class="text-[8px] text-slate-500 mb-1.5">Informasi pribadi dan data akun Anda.</p>

                    <div class="flex items-center gap-2 mb-2">
                        <img src="https://i.pravatar.cc/80?img=47" alt="Adela Parkson" class="w-10 h-10 rounded-full object-cover border-2 border-primary/20">
                        <div>
                            <p class="text-[10px] font-bold text-slate-900">Adela Parkson</p>
                            <p class="text-[8px] text-slate-500">Mahasiswa · Universitas Indonesia</p>
                            <button class="text-[8px] font-semibold text-primary">Ganti Foto</button>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <div>
                            <label class="text-[8px] font-semibold text-slate-500 uppercase tracking-wide">Nama Lengkap</label>
                            <input type="text" value="Adela Parkson" class="mt-0.5 w-full px-2 py-1 text-[10px] border border-slate-200 rounded-lg bg-slate-50 focus:outline-none focus:ring-1 focus:ring-primary">
                        </div>
                        <div>
                            <label class="text-[8px] font-semibold text-slate-500 uppercase tracking-wide">Email</label>
                            <input type="email" value="adela.parkson@ui.ac.id" class="mt-0.5 w-full px-2 py-1 text-[10px] border border-slate-200 rounded-lg bg-slate-50 focus:outline-none focus:ring-1 focus:ring-primary">
                        </div>
                        <div class="grid grid-cols-2 gap-1.5">
                            <div>
                                <label class="text-[8px] font-semibold text-slate-500 uppercase tracking-wide">Universitas</label>
                                <input type="text" value="Universitas Indonesia" class="mt-0.5 w-full px-2 py-1 text-[10px] border border-slate-200 rounded-lg bg-slate-50 focus:outline-none focus:ring-1 focus:ring-primary">
                            </div>
                            <div>
                                <label class="text-[8px] font-semibold text-slate-500 uppercase tracking-wide">Status</label>
                                <select class="mt-0.5 w-full px-2 py-1 text-[10px] border border-slate-200 rounded-lg bg-slate-50 focus:outline-none focus:ring-1 focus:ring-primary">
                                    <option selected>Mahasiswa</option>
                                    <option>Mahasiswa Aktif</option>
                                    <option>Alumni</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <button class="mt-1.5 w-full py-1.5 rounded-lg bg-primary text-white text-[10px] font-bold hover:bg-primary-dark transition">Simpan Perubahan</button>
                </section>

                {{-- Keamanan --}}
                <section class="bg-white rounded-xl border border-slate-100 shadow-sm p-2.5">
                    <h2 class="text-xs font-bold text-slate-800">Keamanan</h2>
                    <p class="text-[8px] text-slate-500 mb-1.5">Kelola password dan keamanan akun.</p>

                    <div class="space-y-1.5">
                        <div>
                            <label class="text-[8px] font-semibold text-slate-500 uppercase tracking-wide">Password Saat Ini</label>
                            <input type="password" placeholder="••••••••" class="mt-0.5 w-full px-2 py-1 text-[10px] border border-slate-200 rounded-lg bg-slate-50 focus:outline-none focus:ring-1 focus:ring-primary">
                        </div>
                        <div>
                            <label class="text-[8px] font-semibold text-slate-500 uppercase tracking-wide">Password Baru</label>
                            <input type="password" placeholder="Minimal 8 karakter" class="mt-0.5 w-full px-2 py-1 text-[10px] border border-slate-200 rounded-lg bg-slate-50 focus:outline-none focus:ring-1 focus:ring-primary">
                        </div>
                        <div>
                            <label class="text-[8px] font-semibold text-slate-500 uppercase tracking-wide">Konfirmasi Password</label>
                            <input type="password" placeholder="Ulangi password baru" class="mt-0.5 w-full px-2 py-1 text-[10px] border border-slate-200 rounded-lg bg-slate-50 focus:outline-none focus:ring-1 focus:ring-primary">
                        </div>
                    </div>

                    <div class="mt-1.5 flex items-center justify-between p-1.5 rounded-lg border border-slate-100 bg-slate-50/50">
                        <div>
                            <p class="text-[9px] font-bold text-slate-800">Autentikasi 2 Faktor</p>
                            <p class="text-[7px] text-slate-500">Tambah lapisan keamanan ekstra</p>
                        </div>
                        <div class="w-8 h-4 bg-slate-200 rounded-full relative cursor-pointer shrink-0">
                            <div class="absolute top-0.5 left-0.5 w-3 h-3 bg-white rounded-full shadow"></div>
                        </div>
                    </div>

                    <button class="mt-1.5 w-full py-1.5 rounded-lg border border-primary text-primary text-[10px] font-bold hover:bg-primary-light transition">Ubah Password</button>
                </section>

                {{-- Privasi & Data --}}
                <section class="bg-white rounded-xl border border-slate-100 shadow-sm p-2.5 col-span-2">
                    <h2 class="text-xs font-bold text-slate-800">Privasi & Data</h2>
                    <p class="text-[8px] text-slate-500 mb-1.5">Kelola data pribadi dan ekspor informasi Anda.</p>

                    <div class="grid grid-cols-3 gap-2">
                        <div class="p-2 rounded-lg border border-slate-100 bg-slate-50/50">
                            <div class="w-6 h-6 rounded-lg bg-sky-100 text-sky-600 flex items-center justify-center mb-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </div>
                            <p class="text-[9px] font-bold text-slate-800">Ekspor Data</p>
                            <p class="text-[7px] text-slate-500 mt-0.5 leading-snug">Download data transaksi format CSV/Excel.</p>
                            <button class="mt-1 text-[8px] font-bold text-primary">Ekspor Sekarang →</button>
                        </div>
                        <div class="p-2 rounded-lg border border-slate-100 bg-slate-50/50">
                            <div class="w-6 h-6 rounded-lg bg-violet-100 text-violet-600 flex items-center justify-center mb-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </div>
                            <p class="text-[9px] font-bold text-slate-800">Privasi Data</p>
                            <p class="text-[7px] text-slate-500 mt-0.5 leading-snug">Data dienkripsi, tidak dibagikan ke pihak ketiga.</p>
                            <button class="mt-1 text-[8px] font-bold text-primary">Baca Kebijakan →</button>
                        </div>
                        <div class="p-2 rounded-lg border border-red-100 bg-red-50/50">
                            <div class="w-6 h-6 rounded-lg bg-red-100 text-red-600 flex items-center justify-center mb-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </div>
                            <p class="text-[9px] font-bold text-red-700">Hapus Akun</p>
                            <p class="text-[7px] text-red-600/80 mt-0.5 leading-snug">Hapus permanen akun dan semua data.</p>
                            <button class="mt-1 text-[8px] font-bold text-red-600">Hapus Akun →</button>
                        </div>
                    </div>
                </section>
            </div>
        </div>

    </main>
</div>

</body>
</html>
