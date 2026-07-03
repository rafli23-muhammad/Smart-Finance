<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.dashboard-head', ['title' => 'Transaksi — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased">

<div class="flex h-full overflow-hidden">

    @include('partials.dashboard-sidebar', ['activePage' => 'transaksi'])

    <div class="flex-1 flex min-w-0 overflow-hidden">

        {{-- Main content --}}
        <main class="flex-1 flex flex-col overflow-hidden p-4 min-w-0">

            {{-- Header --}}
            <div class="flex items-center justify-between shrink-0 mb-3">
                <div>
                    <h1 class="text-lg font-extrabold text-slate-900">Transaksi</h1>
                    <p class="text-[11px] text-slate-500">Kelola semua pemasukan dan pengeluaranmu.</p>
                </div>
                <div class="flex items-center gap-2">
                    <div class="relative hidden md:block">
                        <svg class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" placeholder="Cari transaksi..." class="pl-9 pr-3 py-1.5 text-xs border border-slate-200 rounded-lg w-44 focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>
                    <button class="flex items-center gap-1 px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs text-slate-600">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
                        Filter
                    </button>
                    <button class="relative w-8 h-8 bg-white border border-slate-200 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span class="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                    </button>
                    <img src="https://i.pravatar.cc/80?img=47" alt="Adela" class="w-8 h-8 rounded-full object-cover border-2 border-primary/20">
                </div>
            </div>

            {{-- Summary cards --}}
            <div class="grid grid-cols-4 gap-2 shrink-0 mb-3">
                <div class="bg-white rounded-xl border border-slate-100 p-2.5 shadow-sm">
                    <div class="flex items-center justify-between mb-1">
                        <div class="w-6 h-6 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-3 h-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                        </div>
                        <span class="text-[9px] font-semibold text-green-500">+12.5%</span>
                    </div>
                    <p class="text-[9px] text-slate-400">Total Pemasukan</p>
                    <p class="text-xs font-bold text-slate-900">Rp 8.500.000</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 p-2.5 shadow-sm">
                    <div class="flex items-center justify-between mb-1">
                        <div class="w-6 h-6 bg-red-100 rounded-lg flex items-center justify-center">
                            <svg class="w-3 h-3 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        </div>
                        <span class="text-[9px] font-semibold text-red-500">-8.3%</span>
                    </div>
                    <p class="text-[9px] text-slate-400">Total Pengeluaran</p>
                    <p class="text-xs font-bold text-slate-900">Rp 5.200.000</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 p-2.5 shadow-sm">
                    <div class="flex items-center justify-between mb-1">
                        <div class="w-6 h-6 bg-sky-100 rounded-lg flex items-center justify-center">
                            <svg class="w-3 h-3 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </div>
                        <span class="text-[9px] font-semibold text-green-500">+20.2%</span>
                    </div>
                    <p class="text-[9px] text-slate-400">Saldo</p>
                    <p class="text-xs font-bold text-slate-900">Rp 3.300.000</p>
                </div>
                <div class="bg-white rounded-xl border border-slate-100 p-2.5 shadow-sm">
                    <div class="w-6 h-6 bg-violet-100 rounded-lg flex items-center justify-center mb-1">
                        <svg class="w-3 h-3 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <p class="text-[9px] text-slate-400">Total Transaksi</p>
                    <p class="text-xs font-bold text-slate-900">48 Transaksi</p>
                    <p class="text-[9px] text-slate-400">8 pemasukan · 40 pengeluaran</p>
                </div>
            </div>

            {{-- Table section --}}
            <div class="bg-white rounded-xl border border-slate-100 shadow-sm flex-1 flex flex-col min-h-0 overflow-hidden">
                <div class="px-3 py-2 border-b border-slate-100 shrink-0">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex gap-1">
                            <button class="px-3 py-1 text-[10px] font-semibold bg-primary text-white rounded-lg">Semua</button>
                            <button class="px-3 py-1 text-[10px] font-medium text-slate-500 hover:bg-slate-50 rounded-lg">Pemasukan</button>
                            <button class="px-3 py-1 text-[10px] font-medium text-slate-500 hover:bg-slate-50 rounded-lg">Pengeluaran</button>
                        </div>
                        <div class="flex gap-1.5">
                            <select class="text-[10px] border border-slate-200 rounded-lg px-2 py-1 text-slate-600 bg-white">
                                <option>Semua Kategori</option>
                            </select>
                            <select class="text-[10px] border border-slate-200 rounded-lg px-2 py-1 text-slate-600 bg-white">
                                <option>Semua Metode</option>
                            </select>
                            <button class="text-[10px] border border-slate-200 rounded-lg px-2 py-1 text-slate-600 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                1 Mei – 31 Mei 2024
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex-1 overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 sticky top-0">
                            <tr class="text-[9px] text-slate-400 uppercase">
                                <th class="px-3 py-2 font-semibold">Tanggal</th>
                                <th class="px-3 py-2 font-semibold">Deskripsi</th>
                                <th class="px-3 py-2 font-semibold">Kategori</th>
                                <th class="px-3 py-2 font-semibold">Jenis</th>
                                <th class="px-3 py-2 font-semibold">Metode</th>
                                <th class="px-3 py-2 font-semibold text-right">Nominal</th>
                                <th class="px-3 py-2 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @php
                                $rows = [
                                    ['date' => '17 Mei 2024', 'desc' => 'Uang Saku', 'cat' => 'Pemasukan', 'cat_color' => 'bg-emerald-100 text-emerald-700', 'type' => 'Pemasukan', 'type_color' => 'text-emerald-600', 'method' => 'Bank', 'amount' => '+Rp 2.000.000', 'amount_color' => 'text-emerald-600'],
                                    ['date' => '17 Mei 2024', 'desc' => 'Makan Siang', 'cat' => 'Makanan', 'cat_color' => 'bg-violet-100 text-violet-700', 'type' => 'Pengeluaran', 'type_color' => 'text-red-500', 'method' => 'OVO', 'amount' => '-Rp 35.000', 'amount_color' => 'text-red-500'],
                                    ['date' => '16 Mei 2024', 'desc' => 'Gojek', 'cat' => 'Transportasi', 'cat_color' => 'bg-sky-100 text-sky-700', 'type' => 'Pengeluaran', 'type_color' => 'text-red-500', 'method' => 'OVO', 'amount' => '-Rp 25.000', 'amount_color' => 'text-red-500'],
                                    ['date' => '15 Mei 2024', 'desc' => 'Freelance Design', 'cat' => 'Pemasukan', 'cat_color' => 'bg-emerald-100 text-emerald-700', 'type' => 'Pemasukan', 'type_color' => 'text-emerald-600', 'method' => 'Dana', 'amount' => '+Rp 500.000', 'amount_color' => 'text-emerald-600'],
                                    ['date' => '14 Mei 2024', 'desc' => 'Netflix', 'cat' => 'Hiburan', 'cat_color' => 'bg-pink-100 text-pink-700', 'type' => 'Pengeluaran', 'type_color' => 'text-red-500', 'method' => 'Gopay', 'amount' => '-Rp 54.000', 'amount_color' => 'text-red-500'],
                                    ['date' => '13 Mei 2024', 'desc' => 'Bensin Motor', 'cat' => 'Transportasi', 'cat_color' => 'bg-sky-100 text-sky-700', 'type' => 'Pengeluaran', 'type_color' => 'text-red-500', 'method' => 'Cash', 'amount' => '-Rp 50.000', 'amount_color' => 'text-red-500'],
                                    ['date' => '12 Mei 2024', 'desc' => 'Uang Jajan', 'cat' => 'Pemasukan', 'cat_color' => 'bg-emerald-100 text-emerald-700', 'type' => 'Pemasukan', 'type_color' => 'text-emerald-600', 'method' => 'Bank', 'amount' => '+Rp 300.000', 'amount_color' => 'text-emerald-600'],
                                ];
                            @endphp
                            @foreach ($rows as $row)
                            <tr class="hover:bg-slate-50/50">
                                <td class="px-3 py-2 text-[10px] text-slate-500 whitespace-nowrap">{{ $row['date'] }}</td>
                                <td class="px-3 py-2 text-[11px] font-semibold text-slate-800">{{ $row['desc'] }}</td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9px] font-medium {{ $row['cat_color'] }}">
                                        <span class="w-1 h-1 rounded-full bg-current"></span>{{ $row['cat'] }}
                                    </span>
                                </td>
                                <td class="px-3 py-2 text-[10px] font-medium {{ $row['type_color'] }}">{{ $row['type'] }}</td>
                                <td class="px-3 py-2 text-[10px] text-slate-500">{{ $row['method'] }}</td>
                                <td class="px-3 py-2 text-[11px] font-bold text-right {{ $row['amount_color'] }}">{{ $row['amount'] }}</td>
                                <td class="px-3 py-2">
                                    <div class="flex items-center justify-center gap-1">
                                        <button class="w-6 h-6 rounded flex items-center justify-center text-slate-400 hover:text-primary hover:bg-primary-light transition">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        </button>
                                        <button class="w-6 h-6 rounded flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="px-3 py-2 border-t border-slate-100 flex items-center justify-between shrink-0">
                    <p class="text-[10px] text-slate-400">Menampilkan 1–10 dari 48 transaksi</p>
                    <div class="flex items-center gap-1">
                        <button class="w-6 h-6 rounded text-[10px] text-slate-400 border border-slate-200 flex items-center justify-center">‹</button>
                        <button class="w-6 h-6 rounded text-[10px] font-semibold bg-primary text-white flex items-center justify-center">1</button>
                        <button class="w-6 h-6 rounded text-[10px] text-slate-500 border border-slate-200 flex items-center justify-center">2</button>
                        <button class="w-6 h-6 rounded text-[10px] text-slate-500 border border-slate-200 flex items-center justify-center">3</button>
                        <button class="w-6 h-6 rounded text-[10px] text-slate-400 border border-slate-200 flex items-center justify-center">›</button>
                        <select class="ml-2 text-[10px] border border-slate-200 rounded px-1.5 py-0.5 text-slate-500">
                            <option>10 / halaman</option>
                        </select>
                    </div>
                </div>
            </div>
        </main>

        {{-- Right panel: Tambah Transaksi --}}
        <aside class="hidden xl:flex w-72 bg-white border-l border-slate-100 flex-col shrink-0 overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between shrink-0">
                <h2 class="text-sm font-bold text-slate-900">Tambah Transaksi</h2>
                <button class="w-6 h-6 rounded flex items-center justify-center text-slate-400 hover:bg-slate-100">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="#" method="POST" class="flex-1 overflow-y-auto p-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-[10px] font-semibold text-slate-700 mb-1">Tanggal</label>
                    <div class="relative">
                        <input type="date" value="2024-05-17" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-slate-700 mb-1.5">Jenis Transaksi</label>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button" class="flex flex-col items-center gap-1 p-2.5 border-2 border-emerald-500 bg-emerald-50 rounded-xl">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                            <span class="text-[10px] font-semibold text-emerald-700">Pemasukan</span>
                        </button>
                        <button type="button" class="flex flex-col items-center gap-1 p-2.5 border border-slate-200 rounded-xl hover:border-red-300 transition">
                            <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                            <span class="text-[10px] font-semibold text-slate-500">Pengeluaran</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-slate-700 mb-1">Nama Transaksi</label>
                    <input type="text" placeholder="Contoh: Makan Siang" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30">
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-slate-700 mb-1">Nominal</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">Rp</span>
                        <input type="text" placeholder="0" class="w-full pl-9 pr-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30">
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-slate-700 mb-1">Kategori</label>
                    <select class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg text-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/30">
                        <option>Pilih kategori</option>
                        <option>Makanan</option>
                        <option>Transportasi</option>
                        <option>Hiburan</option>
                        <option>Belanja</option>
                        <option>Pemasukan</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-slate-700 mb-1">Metode Pembayaran</label>
                    <select class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg text-slate-600 focus:outline-none focus:ring-2 focus:ring-primary/30">
                        <option>Pilih metode</option>
                        <option>Bank</option>
                        <option>OVO</option>
                        <option>Dana</option>
                        <option>Gopay</option>
                        <option>Cash</option>
                    </select>
                </div>

                <div>
                    <label class="block text-[10px] font-semibold text-slate-700 mb-1">Catatan <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <textarea rows="2" placeholder="Tambahkan catatan..." class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg resize-none focus:outline-none focus:ring-2 focus:ring-primary/30"></textarea>
                </div>

                <div class="space-y-2 pt-1">
                    <button type="submit" class="w-full py-2.5 text-xs font-semibold text-white bg-primary rounded-xl hover:bg-primary-dark transition shadow-lg shadow-indigo-200">
                        Simpan Transaksi
                    </button>
                    <button type="button" class="w-full py-2.5 text-xs font-semibold text-slate-600 border border-slate-200 rounded-xl hover:bg-slate-50 transition">
                        Batal
                    </button>
                </div>
            </form>
        </aside>
    </div>
</div>

</body>
</html>
