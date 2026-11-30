@extends('layouts.portal')

@section('title', 'Online afspraak maken – SmilePro')
@section('portal_badge', 'Patiëntportaal')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Online afspraak</p>
            <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Online afspraak maken</h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Kies een beschikbaar tijdslot en voeg eventueel een korte opmerking toe. Op de server wordt direct gecontroleerd of het tijdslot nog vrij is.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-2xs">
            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 px-4 py-3.5 text-sm text-red-700" role="alert">
                    <p class="font-semibold">De afspraak kon niet worden opgeslagen</p>
                    <ul class="mt-1 list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($availabilities->isEmpty())
                <div class="text-center py-6">
                    <p class="text-base font-semibold text-slate-900">Er zijn momenteel geen vrije tijdsloten beschikbaar</p>
                    <p class="mt-1.5 text-sm text-slate-600">Probeer het later opnieuw of neem contact op met de praktijk.</p>
                    <a href="{{ route('patient.agenda.index') }}" class="mt-4 inline-flex items-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700">
                        Terug naar de agenda
                    </a>
                </div>
            @else
                <form method="POST" action="{{ route('patient.appointments.store') }}" class="space-y-5" novalidate>
                    @csrf

                    <div>
                        <label for="availability_id" class="block text-sm font-medium text-slate-700">
                            Beschikbaar tijdslot <span class="text-red-600">*</span>
                        </label>
                        <select
                            id="availability_id"
                            name="availability_id"
                            required
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('availability_id') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                        >
                            <option value="">-- Kies een datum, tijd en behandelaar --</option>
                            @foreach ($availabilities as $slot)
                                @php
                                    $currentSelection = old('availability_id', $selectedAvailabilityId);
                                @endphp
                                <option value="{{ $slot->id }}" @selected((int) $currentSelection === $slot->id)>
                                    {{ $slot->specific_date->format('d-m-Y') }} | {{ $slot->formattedTimeRange() }} – {{ $slot->dentist?->user?->name }}{{ $slot->dentist?->specialization ? ' ('.$slot->dentist->specialization.')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('availability_id')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-medium text-slate-700">
                            Opmerking voor de behandelaar <span class="text-slate-400 font-normal">(optioneel)</span>
                        </label>
                        <textarea
                            id="notes"
                            name="notes"
                            rows="4"
                            maxlength="500"
                            placeholder="Bijv. periodieke controle of gevoeligheid bij koude dranken..."
                            class="mt-1.5 block w-full rounded-xl border {{ $errors->has('notes') ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : 'border-slate-300 focus:border-brand-600 focus:ring-brand-200' }} px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:ring-3"
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-slate-500">Maximaal 500 tekens.</p>
                    </div>

                    <div class="pt-2 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <a href="{{ route('patient.availabilities.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-medium border border-slate-300 text-slate-700 hover:bg-slate-50">
                            Annuleren
                        </a>
                        <button
                            type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors shadow-xs cursor-pointer"
                        >
                            Afspraak bevestigen
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
