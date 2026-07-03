<header class="max-w-7xl mx-auto px-6 py-3 shrink-0 w-full">
    <nav class="flex items-center justify-between">
        <a href="/" class="flex items-center gap-2.5">
            <div class="w-9 h-9 bg-primary rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <span class="text-xl font-bold text-slate-900">Smart Finance</span>
        </a>

        <ul class="hidden lg:flex items-center gap-8 text-sm font-medium text-slate-600">
            <li>
                <a href="/" class="{{ ($active ?? '') === 'home' ? 'text-primary border-b-2 border-primary pb-0.5' : 'hover:text-primary transition' }}">Home</a>
            </li>
            <li>
                <a href="/features" class="{{ ($active ?? '') === 'features' ? 'text-primary border-b-2 border-primary pb-0.5' : 'hover:text-primary transition' }}">Features</a>
            </li>
            <li>
                <a href="/about" class="{{ ($active ?? '') === 'about' ? 'text-primary border-b-2 border-primary pb-0.5' : 'hover:text-primary transition' }}">About</a>
            </li>
            <li>
                <a href="/how-it-works" class="{{ ($active ?? '') === 'how-it-works' ? 'text-primary border-b-2 border-primary pb-0.5' : 'hover:text-primary transition' }}">How It Works</a>
            </li>
            <li>
                <a href="/contact" class="{{ ($active ?? '') === 'contact' ? 'text-primary border-b-2 border-primary pb-0.5' : 'hover:text-primary transition' }}">Contact</a>
            </li>
        </ul>

        <div class="flex items-center gap-3">
            <a href="/login" class="hidden sm:inline-flex px-5 py-2.5 text-sm font-semibold text-primary border-2 border-primary rounded-xl hover:bg-primary-light transition">Login</a>
            <a href="/register" class="px-5 py-2.5 text-sm font-semibold text-white bg-primary rounded-xl hover:bg-primary-dark transition shadow-lg shadow-indigo-200">Register</a>
        </div>
    </nav>
</header>
