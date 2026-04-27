<header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur">
    <nav class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3">
        <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold tracking-tight text-slate-900">
            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5">
                    <path d="M3 20l6-10 4 6 3-4 5 8z"/><circle cx="17" cy="6" r="2"/>
                </svg>
            </span>
            <span class="flex flex-col leading-tight">
                <span class="text-base">Atup-atup Falls</span>
                <span class="text-[11px] font-medium uppercase tracking-wider text-slate-500">Hiking Permit System</span>
            </span>
        </a>

        <div class="hidden items-center gap-1 md:flex">
            <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">Home</a>
            <a href="{{ route('home') }}#places" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">Places</a>
            <a href="{{ route('home') }}#about" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">About</a>

            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">Dashboard</a>
                    <a href="{{ route('bookings.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">My Bookings</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf
                    <button class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        <span class="grid h-6 w-6 place-items-center rounded-full bg-brand-100 text-xs font-semibold text-brand-700">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        Sign out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-slate-900">Sign in</a>
                <a href="{{ route('register') }}" class="ml-1 rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-700">
                    Book a hike
                </a>
            @endauth
        </div>

        <details class="relative md:hidden">
            <summary class="list-none cursor-pointer rounded-lg border border-slate-200 bg-white p-2">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </summary>
            <div class="absolute right-0 mt-2 w-56 rounded-xl border border-slate-200 bg-white p-2 shadow-lg">
                <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">Home</a>
                <a href="{{ route('home') }}#places" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">Places</a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">Dashboard</a>
                        <a href="{{ route('bookings.index') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">My Bookings</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="w-full rounded-lg px-3 py-2 text-left text-sm hover:bg-slate-50">Sign out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-sm hover:bg-slate-50">Sign in</a>
                    <a href="{{ route('register') }}" class="block rounded-lg bg-brand-600 px-3 py-2 text-center text-sm font-semibold text-white">Book a hike</a>
                @endauth
            </div>
        </details>
    </nav>
</header>
