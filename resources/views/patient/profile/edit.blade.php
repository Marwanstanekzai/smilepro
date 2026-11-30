@extends('layouts.portal')

@section('title', 'Mijn gegevens – SmilePro')
@section('portal_badge', 'Patiëntportaal')

@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Persoonlijk profiel</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Mijn gegevens wijzigen</h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Houd uw persoonlijke gegevens actueel. U kunt hier uitsluitend uw eigen profiel bekijken en aanpassen.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3.5 text-sm text-red-700" role="alert">
                    <p class="font-semibold">Uw gegevens konden niet worden opgeslagen</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('patient.profile.update') }}" class="space-y-5" novalidate>
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">
                            Volledige naam <span class="text-red-600">*</span>
                        </label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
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
                            value="{{ old('email', $user->email) }}"
                            required
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-slate-700">Geboortedatum</label>
                        <input
                            id="date_of_birth"
                            name="date_of_birth"
                            type="date"
                            value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}"
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('date_of_birth') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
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
                            value="{{ old('insurance_number', $patient->insurance_number) }}"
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
                            value="{{ old('address', $patient->address) }}"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                        >
                    </div>

                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-slate-700">Postcode</label>
                        <input
                            id="postal_code"
                            name="postal_code"
                            type="text"
                            value="{{ old('postal_code', $patient->postal_code) }}"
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
                            value="{{ old('city', $patient->city) }}"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                        >
                    </div>

                    <div>
                        <label for="emergency_contact" class="block text-sm font-medium text-slate-700">Noodcontact</label>
                        <input
                            id="emergency_contact"
                            name="emergency_contact"
                            type="text"
                            value="{{ old('emergency_contact', $patient->emergency_contact) }}"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 focus:border-brand-600 focus:ring-brand-200 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                        >
                    </div>
                </div>

                <div class="pt-3 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <a href="{{ route('patient.dashboard') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-medium border border-slate-300 text-slate-700 hover:bg-slate-50">
                        Terug naar overzicht
                    </a>
                    <button
                        type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors shadow-xs cursor-pointer"
                    >
                        Gegevens opslaan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
