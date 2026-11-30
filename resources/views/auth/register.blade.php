@extends('layouts.public')

@section('title', 'Patiënt registreren – SmilePro')
@section('meta_description', 'Maak een persoonlijk patiëntaccount aan bij tandartspraktijk SmilePro voor online afspraken en gegevensbeheer.')

@section('content')
    <section class="smilepro-hero-bg py-12 sm:py-16">
        <div class="max-w-2xl mx-auto px-4 sm:px-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-lg shadow-slate-200/50 p-6 sm:p-8">
                <div class="text-center">
                    <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-brand-600 text-white shadow-xs" aria-hidden="true">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/>
                        </svg>
                    </span>
                    <h1 class="mt-4 text-2xl font-semibold tracking-tight text-slate-900">Patiëntaccount aanmaken</h1>
                    <p class="mt-2 text-sm text-slate-600">
                        Registreer u veilig als patiënt bij SmilePro. Uw gegevens worden vertrouwelijk en AVG-conform opgeslagen.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mt-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700" role="alert">
                        <p class="font-semibold">Registratie kon niet worden voltooid</p>
                        <ul class="mt-1 list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-6" novalidate>
                    @csrf

                    <div class="space-y-4">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-brand-700">Accountgegevens</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700">
                                    Volledige naam <span class="text-red-600">*</span>
                                </label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Voor- en achternaam"
                                    class="mt-1.5 block w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:outline-none focus:ring-3"
                                >
                                @error('name')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700">
                                    E-mailadres <span class="text-red-600">*</span>
                                </label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autocomplete="email"
                                    placeholder="naam@voorbeeld.nl"
                                    class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:outline-none focus:ring-3"
                                >
                                @error('email')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-sm font-medium text-slate-700">
                                    Wachtwoord <span class="text-red-600">*</span>
                                </label>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimaal 8 tekens"
                                    class="mt-1.5 block w-full rounded-xl border {{ $errors->has('password') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:outline-none focus:ring-3"
                                >
                                @error('password')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-slate-700">
                                    Wachtwoord bevestigen <span class="text-red-600">*</span>
                                </label>
                                <input
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    type="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Herhaal wachtwoord"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 shadow-2xs focus:outline-none focus:ring-3"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 space-y-4">
                        <h2 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Persoonsgegevens (optioneel)</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-slate-700">Geboortedatum</label>
                                <input
                                    id="date_of_birth"
                                    name="date_of_birth"
                                    type="date"
                                    value="{{ old('date_of_birth') }}"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                                >
                                @error('date_of_birth')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="insurance_number" class="block text-sm font-medium text-slate-700">Verzekeringsnummer</label>
                                <input
                                    id="insurance_number"
                                    name="insurance_number"
                                    type="text"
                                    value="{{ old('insurance_number') }}"
                                    placeholder="Optioneel polisnummer"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-2">
                                <label for="address" class="block text-sm font-medium text-slate-700">Adres</label>
                                <input
                                    id="address"
                                    name="address"
                                    type="text"
                                    value="{{ old('address') }}"
                                    placeholder="Straat en huisnummer"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                                >
                            </div>

                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-slate-700">Postcode</label>
                                <input
                                    id="postal_code"
                                    name="postal_code"
                                    type="text"
                                    value="{{ old('postal_code') }}"
                                    placeholder="1234 AB"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                                >
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="city" class="block text-sm font-medium text-slate-700">Woonplaats</label>
                                <input
                                    id="city"
                                    name="city"
                                    type="text"
                                    value="{{ old('city') }}"
                                    placeholder="Woonplaats"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                                >
                            </div>

                            <div>
                                <label for="emergency_contact" class="block text-sm font-medium text-slate-700">Noodcontact</label>
                                <input
                                    id="emergency_contact"
                                    name="emergency_contact"
                                    type="text"
                                    value="{{ old('emergency_contact') }}"
                                    placeholder="Naam en telefoonnummer"
                                    class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                                >
                            </div>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center px-5 py-3 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 transition-colors shadow-xs cursor-pointer"
                    >
                        Account aanmaken
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 text-center text-sm text-slate-600">
                    Heeft u al een account?
                    <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:text-brand-900 transition-colors">
                        Inloggen
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
