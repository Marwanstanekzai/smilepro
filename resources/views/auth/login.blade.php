@extends('layouts.public')

@section('title', 'Inloggen – SmilePro')
@section('meta_description', 'Log veilig in bij tandartspraktijk SmilePro voor uw persoonlijke patiënt- of medewerkersomgeving.')

@section('content')
    <section class="smilepro-hero-bg py-14 sm:py-20">
        <div class="max-w-md mx-auto px-4 sm:px-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/50 p-6 sm:p-8">
                <div class="text-center">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-brand-600 text-white shadow-xs" aria-hidden="true">
                        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/>
                        </svg>
                    </span>
                    <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">Inloggen bij SmilePro</h1>
                    <p class="mt-2 text-sm text-slate-600">
                        Log in met uw e-mailadres en wachtwoord. U wordt automatisch doorgestuurd naar uw eigen omgeving.
                    </p>
                </div>

                @if (session('status'))
                    <div class="mt-6 rounded-xl bg-mint-50 border border-mint-100 px-4 py-3 text-sm text-mint-700" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Inloggen mislukt</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5" novalidate>
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">E-mailadres</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="email"
                            placeholder="naam@voorbeeld.nl"
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:outline-none focus:ring-3"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Wachtwoord</label>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:outline-none focus:ring-3"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                @checked(old('remember'))
                                class="rounded border-slate-300 text-brand-600 focus:ring-brand-600"
                            >
                            <span>Ingelogd blijven</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center px-5 py-3 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 transition-colors shadow-xs cursor-pointer"
                    >
                        Inloggen
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 text-center space-y-2">
                    @if (Route::has('register'))
                        <p class="text-sm text-slate-600">
                            Nog geen patiëntaccount?
                            <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:text-brand-900 transition-colors">
                                Registreer u hier
                            </a>
                        </p>
                    @endif
                    <a href="{{ route('home') }}" class="inline-block text-sm font-medium text-slate-500 hover:text-brand-700 transition-colors">
                        &larr; Terug naar de SmilePro homepage
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
