@extends('layouts.public')

@section('title', 'SmilePro – Moderne Tandartspraktijk')
@section('meta_description', 'Welkom bij tandartspraktijk SmilePro. Professionele mondzorg door 3 tandartsen, 2 mondhygiënisten en 4 assistenten met moderne online patiëntservice.')

@section('content')
    {{-- Hero Section --}}
    <section id="over-ons" class="smilepro-hero-bg border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold tracking-wide bg-brand-100 text-brand-900">
                        <span class="w-2 h-2 rounded-full bg-mint-600" aria-hidden="true"></span>
                        Moderne tandartspraktijk &bull; Persoonlijke zorg
                    </span>

                    <h1 class="mt-6 text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight text-slate-900 leading-tight">
                        Deskundige mondzorg voor een gezonde en stralende glimlach
                    </h1>

                    <p class="mt-5 text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        Welkom bij <strong>SmilePro</strong>. Onze tandartsen, mondhygiënisten en assistenten begeleiden jaarlijks honderden patiënten met persoonlijke aandacht, moderne behandelmethoden en overzichtelijke digitale service.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row gap-3.5">
                        <a href="#behandelingen" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl text-sm sm:text-base font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors shadow-sm">
                            <span>Bekijk behandelingen</span>
                            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                        <a href="#portaal" class="inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-sm sm:text-base font-semibold bg-white text-slate-700 border border-slate-300 hover:border-brand-500 hover:text-brand-700 transition-colors">
                            Over het patiëntportaal
                        </a>
                    </div>

                    <dl class="mt-10 pt-8 border-t border-slate-200/80 grid grid-cols-2 sm:grid-cols-4 gap-6">
                        @foreach ($practiceStats as $stat)
                            <div>
                                <dt class="text-xs sm:text-sm text-slate-500">{{ $stat['label'] }}</dt>
                                <dd class="mt-1 text-2xl sm:text-3xl font-semibold text-slate-900">{{ $stat['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-lg shadow-slate-200/50 p-6 sm:p-8">
                        <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">SmilePro Praktijkoverzicht</p>
                                <h2 class="mt-1 text-lg font-semibold text-slate-900">Zorg zonder onnodig wachten</h2>
                            </div>
                            <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-mint-50 text-mint-700" aria-hidden="true">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                                </svg>
                            </span>
                        </div>

                        <ul class="mt-6 space-y-4">
                            <li class="flex items-start gap-3.5">
                                <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full bg-brand-50 text-brand-700 shrink-0" aria-hidden="true">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">Betrouwbare afsprakenplanning</p>
                                    <p class="text-sm text-slate-600">Duidelijke tijdsloten per behandelaar om fouten en dubbele boekingen te voorkomen.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full bg-brand-50 text-brand-700 shrink-0" aria-hidden="true">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">Volledige mondzorg onder één dak</p>
                                    <p class="text-sm text-slate-600">Directe samenwerking tussen tandartsen, mondhygiënisten en tandartsassistenten.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-3.5">
                                <span class="mt-0.5 inline-flex items-center justify-center w-6 h-6 rounded-full bg-brand-50 text-brand-700 shrink-0" aria-hidden="true">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd"/>
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">Veilige verwerking volgens AVG</p>
                                    <p class="text-sm text-slate-600">Medische gegevens zijn uitsluitend toegankelijk voor bevoegde behandelaars en uzelf.</p>
                                </div>
                            </li>
                        </ul>

                        <div class="mt-6 pt-5 border-t border-slate-100 flex items-center justify-between gap-4 text-sm">
                            <span class="text-slate-500">Openingstijden</span>
                            <span class="font-semibold text-slate-900">Ma t/m Vr &bull; 08:00 – 17:30</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Treatments Section --}}
    <section id="behandelingen" class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-brand-700">Behandelingen</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                    Zorg op maat voor ieder gebit
                </h2>
                <p class="mt-3 text-base text-slate-600 leading-relaxed">
                    Van preventieve controle en mondhygiëne tot specialistische behandeling: wij nemen de tijd voor een heldere uitleg en een passend behandelplan.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($treatments as $treatment)
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 hover:border-brand-200 hover:shadow-md hover:shadow-slate-200/40 transition-all">
                        <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-brand-50 text-brand-700" aria-hidden="true">
                            @switch($treatment['icon'])
                                @case('check')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                    </svg>
                                    @break
                                @case('sparkle')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z"/>
                                    </svg>
                                    @break
                                @case('shield')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 4.5 6.75v5.25c0 4.655 3.21 8.85 7.5 9.75 4.29-.9 7.5-5.095 7.5-9.75V6.75L12 3.75Z"/>
                                    </svg>
                                    @break
                                @case('heart')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                                    </svg>
                                    @break
                                @case('sun')
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
                                    </svg>
                                    @break
                                @default
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                                    </svg>
                            @endswitch
                        </span>

                        <h3 class="mt-4 text-lg font-semibold text-slate-900">{{ $treatment['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600 leading-relaxed">{{ $treatment['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Team Section --}}
    <section id="team" class="py-16 sm:py-20 bg-slate-50 border-y border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-wider text-brand-700">Ons team</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                    Een betrokken en deskundig praktijkteam
                </h2>
                <p class="mt-3 text-base text-slate-600 leading-relaxed">
                    Bij SmilePro werkt een vast team van 9 zorgprofessionals samen om iedere behandeling rustig, zorgvuldig en efficiënt te laten verlopen.
                </p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($teamGroups as $group)
                    <article class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-7 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-4">
                                <span class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-brand-600 text-white text-xl font-semibold">
                                    {{ $group['count'] }}
                                </span>
                                <span class="text-xs font-semibold uppercase tracking-wider text-mint-700 bg-mint-50 px-3 py-1 rounded-full">
                                    SmilePro Team
                                </span>
                            </div>
                            <h3 class="mt-5 text-xl font-semibold text-slate-900">{{ $group['role'] }}</h3>
                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{{ $group['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Patient Portal Section --}}
    <section id="portaal" class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="rounded-3xl bg-slate-900 text-white p-8 sm:p-12 lg:p-14 overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-brand-500/20 text-brand-200">
                            Eigen patiëntomgeving
                        </span>
                        <h2 class="mt-4 text-2xl sm:text-3xl font-semibold tracking-tight text-white">
                            Alles rondom uw mondzorg overzichtelijk online
                        </h2>
                        <p class="mt-4 text-sm sm:text-base text-slate-300 leading-relaxed">
                            SmilePro biedt patiënten een eigen, beveiligde online omgeving. Zo regelt u uw afspraken, persoonlijke gegevens en facturen eenvoudig op desktop en mobiel.
                        </p>

                        <div class="mt-7">
                            @if (Route::has('login'))
                                <div class="flex flex-wrap gap-3">
                                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl text-sm font-semibold bg-brand-500 text-white hover:bg-brand-600 transition-colors">
                                        Inloggen patiëntportaal
                                    </a>
                                    @if (Route::has('register'))
                                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-3 rounded-xl text-sm font-semibold bg-white/10 text-white hover:bg-white/20 transition-colors">
                                            Account aanmaken
                                        </a>
                                    @endif
                                </div>
                            @else
                                <div class="inline-flex items-start gap-3 rounded-xl bg-white/10 border border-white/15 px-4 py-3 text-sm text-slate-200">
                                    <svg class="w-5 h-5 text-brand-200 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                                    </svg>
                                    <span>Het online inlog- en registratieportaal voor patiënten wordt in de volgende ontwikkelstap geactiveerd.</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($portalBenefits as $benefit)
                            <div class="rounded-2xl bg-white/5 border border-white/10 p-5">
                                <h3 class="text-base font-semibold text-white">{{ $benefit['title'] }}</h3>
                                <p class="mt-2 text-sm text-slate-300 leading-relaxed">{{ $benefit['description'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Contact & Opening Hours Section --}}
    <section id="contact" class="py-16 sm:py-20 bg-slate-50 border-t border-slate-200/70">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-6">
                    <p class="text-sm font-semibold uppercase tracking-wider text-brand-700">Contact & bereikbaarheid</p>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-semibold tracking-tight text-slate-900">
                        Vragen of een afspraak plannen?
                    </h2>
                    <p class="mt-3 text-base text-slate-600 leading-relaxed">
                        Onze praktijk in de stad is goed bereikbaar en staat klaar voor nieuwe en bestaande patiënten. Neem gerust contact op met onze balie of assistenten.
                    </p>

                    <div class="mt-8 space-y-4">
                        <div class="rounded-xl bg-white border border-slate-200 p-4 flex items-start gap-4">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-brand-50 text-brand-700 shrink-0" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">Praktijklocatie</p>
                                <p class="text-sm text-slate-600">Tandartspraktijk SmilePro &bull; Centrale praktijklocatie</p>
                            </div>
                        </div>

                        <div class="rounded-xl bg-white border border-slate-200 p-4 flex items-start gap-4">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-lg bg-brand-50 text-brand-700 shrink-0" aria-hidden="true">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-slate-900">E-mail & patiëntcontact</p>
                                <p class="text-sm text-slate-600">info@smilepro.nl</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6">
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-xs">
                        <h3 class="text-lg font-semibold text-slate-900">Openingstijden</h3>
                        <p class="mt-1 text-sm text-slate-500">Behandeling vindt plaats op afspraak.</p>

                        <dl class="mt-6 divide-y divide-slate-100">
                            @foreach ($openingHours as $item)
                                <div class="py-3 flex items-center justify-between gap-4 text-sm">
                                    <dt class="font-medium text-slate-700">{{ $item['day'] }}</dt>
                                    <dd class="{{ $item['hours'] === 'Gesloten' ? 'text-slate-400' : 'font-semibold text-slate-900' }}">
                                        {{ $item['hours'] }}
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
