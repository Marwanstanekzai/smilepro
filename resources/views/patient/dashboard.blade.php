@extends('layouts.portal')

@section('title', 'Patiëntdashboard – SmilePro')
@section('portal_badge', 'Patiëntportaal')

@section('content')
    <div class="space-y-6">
        <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Mijn SmilePro</p>
            <h1 class="mt-1 text-2xl font-semibold text-slate-900">Welkom, {{ $user->name }}</h1>
            <p class="mt-2 text-sm text-slate-600 max-w-2xl">
                Vanuit uw persoonlijke patiëntportaal bekijkt u beschikbare afspraakmomenten, opent u de weekagenda en plant u direct online een afspraak in.
            </p>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('patient.availabilities.index') }}" class="group rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-brand-50/60 hover:border-brand-200 p-4 transition-colors">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Beschikbaarheid</p>
                    <p class="mt-1 text-base font-semibold text-slate-900 group-hover:text-brand-800">Beschikbare afspraken</p>
                    <p class="mt-1 text-xs text-slate-600">{{ $availableSlotsCount }} vrije tijdsloten beschikbaar</p>
                </a>

                <a href="{{ route('patient.agenda.index') }}" class="group rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-brand-50/60 hover:border-brand-200 p-4 transition-colors">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Weekoverzicht</p>
                    <p class="mt-1 text-base font-semibold text-slate-900 group-hover:text-brand-800">Agenda bekijken</p>
                    <p class="mt-1 text-xs text-slate-600">Overzicht per dag van vrije en eigen afspraken</p>
                </a>

                <a href="{{ route('patient.profile.edit') }}" class="group rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-brand-50/60 hover:border-brand-200 p-4 transition-colors">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Profiel</p>
                    <p class="mt-1 text-base font-semibold text-slate-900 group-hover:text-brand-800">Mijn gegevens</p>
                    <p class="mt-1 text-xs text-slate-600">Persoonlijke en adresgegevens wijzigen</p>
                </a>

                <a href="{{ route('patient.appointments.create') }}" class="group rounded-xl border border-brand-600 bg-brand-600 hover:bg-brand-700 p-4 text-white transition-colors">
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-100">Direct boeken</p>
                    <p class="mt-1 text-base font-semibold">Online afspraak maken</p>
                    <p class="mt-1 text-xs text-brand-100">Kies uw behandelaar en gewenste tijdslot</p>
                </a>
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Uw geplande afspraken</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Overzicht van uw aankomende bevestigde afspraken bij SmilePro.</p>
                </div>
                <a href="{{ route('patient.agenda.index') }}" class="text-sm font-medium text-brand-700 hover:text-brand-900">
                    Volledige agenda &rarr;
                </a>
            </div>

            @if ($upcomingAppointments->isEmpty())
                <div class="p-6 text-sm text-slate-600">
                    U heeft op dit moment nog geen aankomende afspraken gepland.
                    <a href="{{ route('patient.appointments.create') }}" class="font-semibold text-brand-700 hover:underline ml-1">Plan direct een online afspraak</a>.
                </div>
            @else
                <ul class="divide-y divide-slate-100">
                    @foreach ($upcomingAppointments as $appointment)
                        <li class="px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">
                                    {{ $appointment->appointment_date->translatedFormat('l d F Y') }} &bull; {{ $appointment->formattedTimeRange() }}
                                </p>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Behandelaar: {{ $appointment->dentist?->user?->name ?? 'SmilePro Behandelaar' }}
                                    @if ($appointment->dentist?->specialization)
                                        ({{ $appointment->dentist->specialization }})
                                    @endif
                                </p>
                                @if ($appointment->notes)
                                    <p class="mt-1 text-xs text-slate-500">Opmerking: {{ $appointment->notes }}</p>
                                @endif
                            </div>
                            <span class="inline-flex items-center self-start sm:self-center px-2.5 py-1 rounded-full text-xs font-semibold bg-mint-50 text-mint-700">
                                Bevestigd
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
