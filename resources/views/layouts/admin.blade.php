<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin &middot; {{ $title ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: { sans: ['Inter', 'sans-serif'] },
            colors: { brand: { 50:'#ecfdf5',100:'#d1fae5',200:'#a7f3d0',300:'#6ee7b7',400:'#34d399',500:'#10b981',600:'#059669',700:'#047857',800:'#065f46',900:'#064e3b' } } } } };
    </script>
    <style> body { font-family: 'Inter', sans-serif; } </style>
    @stack('head')
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 flex-col border-r border-slate-200 bg-white md:flex">
            <div class="border-b border-slate-100 p-5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M3 20l6-10 4 6 3-4 5 8z"/><circle cx="17" cy="6" r="2"/></svg>
                    </span>
                    <span class="flex flex-col">
                        <span class="text-sm font-bold text-slate-900">Atup-atup Admin</span>
                        <span class="text-[11px] text-slate-500">Hiking Permit System</span>
                    </span>
                </a>
            </div>

            @php
                $links = [
                    ['route' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h14V10'],
                    ['route' => 'admin.bookings.index', 'label' => 'Bookings', 'icon' => 'M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4z'],
                    ['route' => 'admin.users.index', 'label' => 'Users', 'icon' => 'M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M5 7a4 4 0 1 0 8 0 4 4 0 0 0-8 0'],
                    ['route' => 'admin.limits.index', 'label' => 'Daily Limits', 'icon' => 'M12 8v4l3 3M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z'],
                    ['route' => 'admin.places.index', 'label' => 'Places', 'icon' => 'M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0z M12 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4z'],
                ];
            @endphp

            <nav class="flex-1 space-y-1 p-3">
                @foreach ($links as $l)
                    @php $active = request()->routeIs($l['route']) || request()->routeIs($l['route'] . '.*') || str_starts_with(request()->route()?->getName() ?? '', str_replace('.index', '.', $l['route'])); @endphp
                    <a href="{{ route($l['route']) }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium {{ $active ? 'bg-brand-50 text-brand-800' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-4 w-4"><path d="{{ $l['icon'] }}"/></svg>
                        {{ $l['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-slate-100 p-3">
                <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">View public site</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="mt-1 w-full rounded-lg px-3 py-2 text-left text-sm text-slate-600 hover:bg-slate-50">Sign out</button>
                </form>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-3 md:px-8">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-400">Admin</p>
                    <h1 class="text-lg font-semibold text-slate-900">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden text-sm text-slate-500 md:block">{{ auth()->user()->name }}</span>
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-brand-100 text-sm font-semibold text-brand-700">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </div>
            </header>

            @if (session('status'))
                <div class="mx-4 mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 md:mx-8">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mx-4 mt-4 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 md:mx-8">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                    </ul>
                </div>
            @endif

            <main class="flex-1 p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
