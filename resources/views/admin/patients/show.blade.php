@extends('layouts.admin')

@section('title', 'Patiëntdetails – SmilePro Admin')
@section('page_title', 'Patiëntdetails')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <a href="{{ route('admin.patients.index') }}" class="text-xs font-semibold text-brand-700 hover:text-brand-900">
                    &larr; Terug naar patiëntenoverzicht
                </a>
                <h2 class="mt-1 text-2xl font-semibold text-slate-900">{{ $patient->user?->name }}</h2>
                <p class="text-sm text-slate-600">{{ $patient->user?->email }}</p>
            </div>

            <div class="flex items-center gap-3">
                @if ($patient->user?->is_active)
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-mint-50 text-mint-700">Actief account</span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Inactief account</span>
                @endif
                <a href="{{ route('admin.patients.edit', $patient) }}" class="inline-flex items-center px-4 py-2 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors">
                    Gegevens bewerken
                </a>
            </div>
        </div>

        <section class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="text-base font-semibold text-slate-900">Persoonlijke gegevens</h3>
            <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Geboortedatum</dt>
                    <dd class="mt-1 text-slate-900">{{ $patient->date_of_birth?->format('d-m-Y') ?? 'Niet ingevuld' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Adres</dt>
                    <dd class="mt-1 text-slate-900">{{ $patient->address ?: 'Niet ingevuld' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Postcode & woonplaats</dt>
                    <dd class="mt-1 text-slate-900">{{ trim(($patient->postal_code ?? '').' '.($patient->city ?? '')) ?: 'Niet ingevuld' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Verzekeringsnummer</dt>
                    <dd class="mt-1 text-slate-900">{{ $patient->insurance_number ?: 'Niet ingevuld' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Noodcontact</dt>
                    <dd class="mt-1 text-slate-900">{{ $patient->emergency_contact ?: 'Niet ingevuld' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Geregistreerd op</dt>
                    <dd class="mt-1 text-slate-900">{{ $patient->created_at?->format('d-m-Y H:i') }}</dd>
                </div>
            </dl>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Recente afspraken</h3>
            </div>

            @if ($patient->appointments->isEmpty())
                <div class="p-6 text-sm text-slate-500">
                    Deze patiënt heeft nog geen geregistreerde afspraken.
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($patient->appointments as $appointment)
                        <li class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 text-sm">
                            <div>
                                <p class="font-medium text-slate-900">
                                    {{ $appointment->appointment_date->format('d-m-Y') }} &bull; {{ $appointment->formattedTimeRange() }}
                                </p>
                                <p class="text-xs text-slate-600">
                                    Behandelaar: {{ $appointment->dentist?->user?->name ?? 'Onbekend' }}
                                </p>
                            </div>
                            <span class="inline-flex items-center self-start sm:self-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-brand-50 text-brand-700">
                                {{ $appointment->status }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
