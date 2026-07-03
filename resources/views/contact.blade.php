<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    @include('partials.landing-head', ['title' => 'Contact — Smart Finance'])
</head>
<body class="h-full bg-[#F8FAFC] text-slate-800 antialiased flex flex-col">

    <div class="fixed inset-0 pointer-events-none overflow-hidden -z-10">
        <div class="blob-top absolute -top-32 -right-32 w-[600px] h-[600px] rounded-full"></div>
        <div class="blob-bottom absolute -bottom-48 -left-48 w-[500px] h-[500px] rounded-full"></div>
    </div>

    @include('partials.navbar', ['active' => 'contact'])

    <main class="flex-1 min-h-0 max-w-7xl mx-auto w-full px-6 flex items-center">
        <div class="grid lg:grid-cols-2 gap-6 w-full items-center">

            {{-- Info --}}
            <div>
                <p class="text-[10px] font-bold tracking-widest text-primary uppercase mb-2">Hubungi Kami</p>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight mb-3">
                    Ada Pertanyaan?<br>Kami Siap Membantu
                </h1>
                <p class="text-sm text-slate-500 leading-relaxed mb-5 max-w-md">
                    Tim Smart Finance siap membantu kamu. Kirim pesan melalui form di samping atau hubungi kami langsung.
                </p>

                <div class="space-y-3">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-primary-light rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400">Email</p>
                            <p class="text-xs font-semibold text-slate-800">support@smartfinance.id</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-primary-light rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400">Telepon</p>
                            <p class="text-xs font-semibold text-slate-800">+62 812-3456-7890</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-primary-light rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-slate-400">Lokasi</p>
                            <p class="text-xs font-semibold text-slate-800">Jakarta, Indonesia</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <form action="#" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Masukkan nama kamu" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" placeholder="nama@email.com" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition">
                    </div>
                    <div>
                        <label class="block text-[10px] font-semibold text-slate-700 mb-1">Pesan</label>
                        <textarea name="message" rows="3" placeholder="Tulis pesan kamu di sini..." class="w-full px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full px-5 py-2.5 text-sm font-semibold text-white bg-primary rounded-xl hover:bg-primary-dark transition shadow-lg shadow-indigo-200">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
