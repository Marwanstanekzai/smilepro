@extends('layouts.admin')

@section('title', 'Patiënt bewerken – SmilePro Admin')
@section('page_title', 'Patiëntgegevens bewerken')

@section('content')
    <div class="max-w-3xl space-y-6">
        <div>
            <a href="{{ route('admin.patients.show', $patient) }}" class="text-xs font-semibold text-brand-700 hover:text-brand-900">
                &larr; Terug naar patiëntdetails
            </a>
            <h2 class="mt-1 text-2xl font-semibold text-slate-900">{{ $patient->user?->name }}</h2>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3.5 text-sm text-red-700" role="alert">
                    <p class="font-semibold">De wijzigingen konden niet worden opgeslagen</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.patients.update', $patient) }}" class="space-y-5" novalidate>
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
                            value="{{ old('name', $patient->user?->name) }}"
                            required
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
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
                            value="{{ old('email', $patient->user?->email) }}"
                            required
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('email') ? 'border-red-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="is_active" class="block text-sm font-medium text-slate-700">Accountstatus</label>
                        <select
                            id="is_active"
                            name="is_active"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                        >
                            <option value="1" @selected((string) old('is_active', $patient->user?->is_active ? '1' : '0') === '1')>Actief</option>
                            <option value="0" @selected((string) old('is_active', $patient->user?->is_active ? '1' : '0') === '0')>Inactief</option>
                        </select>
                    </div>

                    <div>
                        <label for="date_of_birth" class="block text-sm font-medium text-slate-700">Geboortedatum</label>
                        <input
                            id="date_of_birth"
                            name="date_of_birth"
                            type="date"
                            value="{{ old('date_of_birth', $patient->date_of_birth?->format('Y-m-d')) }}"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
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
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                        >
                    </div>

                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-slate-700">Postcode</label>
                        <input
                            id="postal_code"
                            name="postal_code"
                            type="text"
                            value="{{ old('postal_code', $patient->postal_code) }}"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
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
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                        >
                    </div>

                    <div>
                        <label for="insurance_number" class="block text-sm font-medium text-slate-700">Verzekeringsnummer</label>
                        <input
                            id="insurance_number"
                            name="insurance_number"
                            type="text"
                            value="{{ old('insurance_number', $patient->insurance_number) }}"
                            class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                        >
                    </div>
                </div>

                <div>
                    <label for="emergency_contact" class="block text-sm font-medium text-slate-700">Noodcontact</label>
                    <input
                        id="emergency_contact"
                        name="emergency_contact"
                        type="text"
                        value="{{ old('emergency_contact', $patient->emergency_contact) }}"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    >
                </div>

                <div class="pt-3 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <a href="{{ route('admin.patients.show', $patient) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-medium border border-slate-300 text-slate-700 hover:bg-slate-50">
                        Annuleren
                    </a>
                    <button
                        type="submit"
                        class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors cursor-pointer"
                    >
                        Wijzigingen opslaan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
