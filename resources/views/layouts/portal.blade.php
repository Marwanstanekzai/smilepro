<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portaal – SmilePro')</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-800 antialiased">
    @php
        $isPatient = auth()->user()?->hasRole(\App\Models\Role::PATIENT) ?? false;
    @endphp

    <header class="sticky top-0 z-30 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ $isPatient ? route('patient.dashboard') : route('home') }}" class="inline-flex items-center gap-2 font-semibold text-slate-900">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-brand-600 text-white text-sm font-bold">SP</span>
                    <span>SmilePro</span>
                </a>
                <span class="hidden sm:inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-mint-50 text-mint-700">
                    @yield('portal_badge', 'Persoonlijke omgeving')
                </span>
            </div>

            @if ($isPatient)
                <nav class="hidden md:flex items-center gap-1" aria-label="Patiëntportaal navigatie">
                    <a href="{{ route('patient.dashboard') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('patient.dashboard') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} transition-colors">
                        Overzicht
                    </a>
                    <a href="{{ route('patient.availabilities.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('patient.availabilities.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} transition-colors">
                        Beschikbare afspraken
                    </a>
                    <a href="{{ route('patient.agenda.index') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('patient.agenda.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} transition-colors">
                        Agenda
                    </a>
                    <a href="{{ route('patient.profile.edit') }}" class="px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('patient.profile.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }} transition-colors">
                        Mijn gegevens
                    </a>
                    <a href="{{ route('patient.appointments.create') }}" class="px-3 py-2 rounded-lg text-sm font-semibold {{ request()->routeIs('patient.appointments.*') ? 'bg-brand-700 text-white' : 'bg-brand-600 text-white hover:bg-brand-700' }} transition-colors">
                        Online afspraak
                    </a>
                </nav>
            @endif

            <div class="flex items-center gap-3">
                <span class="hidden lg:inline text-sm text-slate-600">{{ auth()->user()?->name }}</span>

                <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-semibold border border-slate-300 text-slate-700 hover:bg-slate-100 transition-colors cursor-pointer"
                    >
                        Uitloggen
                    </button>
                </form>

                @if ($isPatient)
                    <button
                        type="button"
                        data-portal-menu-toggle
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                        aria-controls="portal-mobile-nav"
                        aria-expanded="false"
                        aria-label="Portaalmenu openen of sluiten"
                    >
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                @else
                    <form method="POST" action="{{ route('logout') }}" class="md:hidden">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-sm font-semibold border border-slate-300 text-slate-700 hover:bg-slate-100"
                        >
                            Uitloggen
                        </button>
                    </form>
                @endif
            </div>
        </div>

        @if ($isPatient)
            <div id="portal-mobile-nav" data-portal-mobile-menu class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1">
                <a href="{{ route('patient.dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('patient.dashboard') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    Overzicht
                </a>
                <a href="{{ route('patient.availabilities.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('patient.availabilities.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    Beschikbare afspraken
                </a>
                <a href="{{ route('patient.agenda.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('patient.agenda.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    Agenda
                </a>
                <a href="{{ route('patient.profile.edit') }}" class="block px-3 py-2 rounded-lg text-sm font-medium {{ request()->routeIs('patient.profile.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                    Mijn gegevens
                </a>
                <a href="{{ route('patient.appointments.create') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold bg-brand-600 text-white text-center">
                    Online afspraak maken
                </a>
                <div class="pt-2 mt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs text-slate-500">{{ auth()->user()?->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-slate-300 text-slate-700 hover:bg-slate-100">
                            Uitloggen
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
        @if (session('status'))
            <div class="mb-6 rounded-xl bg-mint-50 border border-mint-100 px-4 py-3.5 text-sm font-medium text-mint-700" role="status">
                {{ session('status') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
