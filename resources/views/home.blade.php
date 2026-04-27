@extends('layouts.app')

@section('content')
    <section class="relative overflow-hidden rounded-3xl border border-slate-200 bg-gradient-to-br from-brand-600 via-brand-700 to-emerald-900 p-8 text-white shadow-xl sm:p-14">
        <div class="absolute inset-0 opacity-20" aria-hidden="true">
            <svg class="h-full w-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 70 L20 40 L35 55 L50 20 L65 45 L80 30 L100 60 L100 100 L0 100 Z" fill="currentColor"/>
            </svg>
        </div>

        <div class="relative max-w-2xl">
            <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wider ring-1 ring-white/20">
                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                Now accepting bookings
            </span>
            <h1 class="mt-4 text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                Hike to Atup-atup Falls.<br>
                <span class="text-brand-200">Book your permit in minutes.</span>
            </h1>
            <p class="mt-4 max-w-xl text-white/80">
                An emerging tourist destination nestled in Barangay Culandanum, Aborlan, Palawan.
                Secure your visit day and get your hiking permit through a simple, guided booking process.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-800 shadow hover:bg-brand-50">
                            Go to admin
                        </a>
                    @else
                        <a href="{{ route('bookings.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-800 shadow hover:bg-brand-50">
                            Book a hiking date
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-brand-800 shadow hover:bg-brand-50">
                        Create your account
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-white/10 px-5 py-3 text-sm font-semibold text-white ring-1 ring-white/30 hover:bg-white/20">
                        I already have an account
                    </a>
                @endauth
            </div>

            <dl class="mt-10 grid grid-cols-3 gap-4 max-w-lg text-sm">
                <div>
                    <dt class="text-white/60">Location</dt>
                    <dd class="font-semibold">Aborlan, Palawan</dd>
                </div>
                <div>
                    <dt class="text-white/60">Entry Point</dt>
                    <dd class="font-semibold">Sitio Manaile, Narra</dd>
                </div>
                <div>
                    <dt class="text-white/60">Permit</dt>
                    <dd class="font-semibold">Required daily</dd>
                </div>
            </dl>
        </div>
    </section>

    <section id="about" class="mt-14 grid gap-6 md:grid-cols-3">
        @foreach ([
            ['title' => 'Reserve a date', 'desc' => 'Pick an available day from the calendar. Slots are limited per day to preserve the trail.', 'icon' => 'calendar'],
            ['title' => 'Get your permit', 'desc' => 'Submit your details and receive a reference number once your booking is approved.', 'icon' => 'ticket'],
            ['title' => 'Hike responsibly', 'desc' => 'Meet at Sitio Manaile entry point with your reference. Leave no trace. Take only photos.', 'icon' => 'leaf'],
        ] as $step)
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="grid h-10 w-10 place-items-center rounded-xl bg-brand-50 text-brand-700">
                    @if ($step['icon'] === 'calendar')
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    @elseif ($step['icon'] === 'ticket')
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4z"/><path d="M13 6v12"/></svg>
                    @else
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5"><path d="M11 20A7 7 0 0 1 4 13c0-6 7-11 7-11s7 5 7 11a7 7 0 0 1-7 7z"/><path d="M11 20v-8"/></svg>
                    @endif
                </div>
                <h3 class="mt-4 text-lg font-semibold text-slate-900">{{ $step['title'] }}</h3>
                <p class="mt-1 text-sm text-slate-600">{{ $step['desc'] }}</p>
            </div>
        @endforeach
    </section>

    <section id="places" class="mt-16">
        <div class="flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Places to visit</h2>
                <p class="mt-1 text-sm text-slate-600">An overview of what awaits you along the Atup-atup trail.</p>
            </div>
        </div>

        @if ($places->isEmpty())
            <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                Places will appear here once the admin adds them.
            </div>
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($places as $place)
                    <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:shadow-md">
                        <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                            @if ($place->image_path)
                                <img src="{{ asset('storage/' . $place->image_path) }}" alt="{{ $place->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-brand-100 to-emerald-50 text-brand-700">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="h-16 w-16"><path d="M3 20l6-10 4 6 3-4 5 8z"/><circle cx="17" cy="6" r="2"/></svg>
                                </div>
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="text-base font-semibold text-slate-900">{{ $place->title }}</h3>
                            <p class="mt-1 line-clamp-3 text-sm text-slate-600">{{ $place->description }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-16 overflow-hidden rounded-3xl bg-slate-900 p-10 text-white">
        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-center">
            <div>
                <h2 class="text-2xl font-bold tracking-tight">Ready to plan your hike?</h2>
                <p class="mt-1 max-w-lg text-slate-300">Create an account to reserve a day and receive your hiking permit.</p>
            </div>
            @auth
                <a href="{{ route('bookings.create') }}" class="rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-brand-400">Book now</a>
            @else
                <a href="{{ route('register') }}" class="rounded-xl bg-brand-500 px-5 py-3 text-sm font-semibold text-white shadow hover:bg-brand-400">Get started</a>
            @endauth
        </div>
    </section>
@endsection
