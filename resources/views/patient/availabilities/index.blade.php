@extends('layouts.portal')

@section('title', 'Beschikbare afspraken – SmilePro')
@section('portal_badge', 'Patiëntportaal')

@section('content')
    <div class="space-y-6">
        <section class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Online plannen</p>
                <h1 class="mt-1 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">Beschikbare afspraken bekijken</h1>
                <p class="mt-1.5 text-sm text-slate-600">
                    Bekijk alle vrije tijdsloten per behandelaar en kies direct een geschikt moment om uw afspraak vast te leggen.
                </p>
            </div>
            <a href="{{ route('patient.agenda.index') }}" class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-50 transition-colors">
                Bekijk in weekagenda
            </a>
        </section>

        {{-- Filterformulier --}}
        <section class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5">
            <form method="GET" action="{{ route('patient.availabilities.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                <div>
                    <label for="dentist_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Behandelaar</label>
                    <select
                        id="dentist_id"
                        name="dentist_id"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    >
                        <option value="">Alle behandelaars</option>
                        @foreach ($dentists as $dentist)
                            <option value="{{ $dentist->id }}" @selected((int) $selectedDentistId === $dentist->id)>
                                {{ $dentist->user?->name }}{{ $dentist->specialization ? ' – '.$dentist->specialization : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Datum</label>
                    <input
                        id="date"
                        name="date"
                        type="date"
                        value="{{ $selectedDate }}"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    >
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors cursor-pointer">
                        Filteren
                    </button>
                    @if ($selectedDentistId || $selectedDate)
                        <a href="{{ route('patient.availabilities.index') }}" class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-xl text-sm font-medium border border-slate-300 text-slate-700 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        {{-- Lijst met beschikbare tijdsloten --}}
        @if ($availabilities->isEmpty())
            <section class="bg-white rounded-2xl border border-slate-200 p-8 text-center">
                <p class="text-base font-semibold text-slate-900">Geen beschikbare tijdsloten gevonden</p>
                <p class="mt-1.5 text-sm text-slate-600">
                    Pas het filter aan of bekijk een andere week in de agenda.
                </p>
            </section>
        @else
            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4" aria-label="Overzicht van beschikbare afspraakmomenten">
                @foreach ($availabilities as $slot)
                    <article class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col justify-between gap-4 hover:border-brand-200 hover:shadow-sm transition-all">
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-mint-50 text-mint-700">
                                    Beschikbaar
                                </span>
                                <span class="text-xs font-medium text-slate-500">
                                    {{ $slot->specific_date->format('d-m-Y') }}
                                </span>
                            </div>

                            <h2 class="mt-3 text-lg font-semibold text-slate-900">
                                {{ $slot->formattedTimeRange() }}
                            </h2>

                            <p class="mt-1 text-sm font-medium text-slate-700">
                                {{ $slot->dentist?->user?->name ?? 'SmilePro Behandelaar' }}
                            </p>

                            @if ($slot->dentist?->specialization)
                                <p class="mt-0.5 text-xs text-slate-500">{{ $slot->dentist->specialization }}</p>
                            @endif
                        </div>

                        <a
                            href="{{ route('patient.appointments.create', ['availability_id' => $slot->id]) }}"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors"
                        >
                            Afspraak maken
                        </a>
                    </article>
                @endforeach
            </section>
        @endif
    </div>
@endsection
