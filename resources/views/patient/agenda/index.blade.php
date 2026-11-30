@extends('layouts.portal')

@section('title', 'Agenda bekijken – SmilePro')
@section('portal_badge', 'Patiëntportaal')

@section('content')
    <div class="space-y-6">
        <section class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Weekagenda</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Agenda bekijken</h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Overzicht van beschikbare afspraakmomenten en uw eigen geplande afspraken van
                    <strong>{{ $weekStart->format('d-m-Y') }}</strong> t/m <strong>{{ $weekEnd->format('d-m-Y') }}</strong>.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a
                    href="{{ route('patient.agenda.index', array_filter(['week' => $previousWeek, 'dentist_id' => $selectedDentistId])) }}"
                    class="inline-flex items-center px-3.5 py-2 rounded-xl text-sm font-medium bg-white border border-slate-300 text-slate-700 hover:bg-slate-50"
                >
                    &larr; Vorige week
                </a>
                <a
                    href="{{ route('patient.agenda.index', array_filter(['dentist_id' => $selectedDentistId])) }}"
                    class="inline-flex items-center px-3.5 py-2 rounded-xl text-sm font-medium bg-white border border-slate-300 text-slate-700 hover:bg-slate-50"
                >
                    Deze week
                </a>
                <a
                    href="{{ route('patient.agenda.index', array_filter(['week' => $nextWeek, 'dentist_id' => $selectedDentistId])) }}"
                    class="inline-flex items-center px-3.5 py-2 rounded-xl text-sm font-medium bg-white border border-slate-300 text-slate-700 hover:bg-slate-50"
                >
                    Volgende week &rarr;
                </a>
            </div>
        </section>

        {{-- Filter op behandelaar + legenda --}}
        <section class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <form method="GET" action="{{ route('patient.agenda.index') }}" class="flex flex-col sm:flex-row sm:items-center gap-3">
                <input type="hidden" name="week" value="{{ $weekStart->toDateString() }}">
                <label for="agenda_dentist_id" class="text-xs font-semibold uppercase tracking-wider text-slate-600">Behandelaar</label>
                <select
                    id="agenda_dentist_id"
                    name="dentist_id"
                    class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                >
                    <option value="">Alle behandelaars</option>
                    @foreach ($dentists as $dentist)
                        <option value="{{ $dentist->id }}" @selected((int) $selectedDentistId === $dentist->id)>
                            {{ $dentist->user?->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 cursor-pointer">
                    Toepassen
                </button>
            </form>

            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600">
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-600" aria-hidden="true"></span>
                    Uw geboekte afspraak
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-mint-600" aria-hidden="true"></span>
                    Beschikbaar tijdslot
                </span>
            </div>
        </section>

        {{-- Responsive weekagenda (1 kolom mobiel, 2 tablet, 7 desktop of overzichtelijke grid) --}}
        <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4" aria-label="Weekagenda">
            @foreach ($days as $day)
                @php
                    $isToday = $day['date']->isToday();
                @endphp
                <article class="bg-white rounded-2xl border {{ $isToday ? 'border-brand-500 ring-1 ring-brand-200' : 'border-slate-200' }} flex flex-col overflow-hidden">
                    <header class="px-4 py-3 border-b {{ $isToday ? 'bg-brand-50 border-brand-100' : 'bg-slate-50 border-slate-200' }} flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider {{ $isToday ? 'text-brand-700' : 'text-slate-500' }}">
                                {{ $day['date']->translatedFormat('l') }}
                            </p>
                            <p class="text-sm font-semibold text-slate-900">
                                {{ $day['date']->format('d-m-Y') }}
                            </p>
                        </div>
                        @if ($isToday)
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-brand-600 text-white">Vandaag</span>
                        @endif
                    </header>

                    <div class="p-4 space-y-2.5 flex-1">
                        @foreach ($day['appointments'] as $appointment)
                            <div class="rounded-xl bg-brand-50 border border-brand-200 p-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-brand-900">{{ $appointment->formattedTimeRange() }}</span>
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-brand-600 text-white">Geboekt</span>
                                </div>
                                <p class="mt-1 text-xs font-medium text-brand-900">
                                    {{ $appointment->dentist?->user?->name ?? 'SmilePro Behandelaar' }}
                                </p>
                                @if ($appointment->notes)
                                    <p class="mt-0.5 text-[11px] text-brand-700 truncate">{{ $appointment->notes }}</p>
                                @endif
                            </div>
                        @endforeach

                        @foreach ($day['availabilities'] as $slot)
                            <a
                                href="{{ route('patient.appointments.create', ['availability_id' => $slot->id]) }}"
                                class="block rounded-xl border border-slate-200 hover:border-mint-600 hover:bg-mint-50/50 p-3 transition-colors"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-semibold text-slate-900">{{ $slot->formattedTimeRange() }}</span>
                                    <span class="text-[11px] font-semibold text-mint-700">Vrij &rarr;</span>
                                </div>
                                <p class="mt-1 text-xs text-slate-600">
                                    {{ $slot->dentist?->user?->name ?? 'SmilePro Behandelaar' }}
                                </p>
                            </a>
                        @endforeach

                        @if ($day['appointments']->isEmpty() && $day['availabilities']->isEmpty())
                            <p class="text-xs text-slate-400 py-4 text-center">Geen tijdsloten op deze dag</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    </div>
@endsection
