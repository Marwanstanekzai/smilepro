@extends('layouts.admin')

@section('title', 'Patiëntenbeheer – SmilePro Admin')
@section('page_title', 'Patiëntenbeheer')

@section('content')
    <div class="space-y-6">
        <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Praktijkadministratie</p>
                    <h2 class="mt-1 text-xl font-semibold text-slate-900">Geregistreerde patiënten</h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Bekijk, zoek en beheer alle patiëntprofielen uit de database ({{ $patients->total() }} gevonden).
                    </p>
                </div>
            </div>

            <form method="GET" action="{{ route('admin.patients.index') }}" class="mt-5 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                <div class="md:col-span-2">
                    <label for="search" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Zoeken</label>
                    <input
                        id="search"
                        name="search"
                        type="text"
                        value="{{ $search }}"
                        placeholder="Zoek op naam, e-mail, woonplaats of polisnummer..."
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    >
                </div>

                <div>
                    <label for="status" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Accountstatus</label>
                    <select
                        id="status"
                        name="status"
                        class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    >
                        <option value="">Alle statussen</option>
                        <option value="active" @selected($status === 'active')>Actief</option>
                        <option value="inactive" @selected($status === 'inactive')>Inactief</option>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700 transition-colors cursor-pointer">
                        Zoeken
                    </button>
                    @if ($search || $status)
                        <a href="{{ route('admin.patients.index') }}" class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-xl text-sm font-medium border border-slate-300 text-slate-700 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Naam</th>
                            <th class="px-6 py-3">E-mailadres</th>
                            <th class="px-6 py-3">Woonplaats</th>
                            <th class="px-6 py-3">Afspraken</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Acties</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($patients as $patient)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-6 py-3.5 font-medium text-slate-900">
                                    {{ $patient->user?->name ?? 'Onbekend' }}
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">
                                    {{ $patient->user?->email ?? '–' }}
                                </td>
                                <td class="px-6 py-3.5 text-slate-600">
                                    {{ $patient->city ?: '–' }}
                                </td>
                                <td class="px-6 py-3.5 text-slate-700">
                                    {{ $patient->appointments_count }}
                                </td>
                                <td class="px-6 py-3.5">
                                    @if ($patient->user?->is_active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-mint-50 text-mint-700">Actief</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">Inactief</span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.patients.show', $patient) }}" class="text-xs font-semibold text-brand-700 hover:text-brand-900">
                                        Bekijken
                                    </a>
                                    <a href="{{ route('admin.patients.edit', $patient) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition-colors">
                                        Bewerken
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-500">
                                    Geen patiënten gevonden voor de huidige zoekopdracht.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($patients->hasPages())
                <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/50">
                    {{ $patients->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
