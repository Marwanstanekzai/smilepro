@extends('layouts.admin')

@section('title', 'Admin-dashboard – SmilePro')
@section('page_title', 'Admin-dashboard')

@section('content')
    <div class="space-y-6">
        <section class="bg-white rounded-2xl border border-slate-200 p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Afgeschermde beheeromgeving</p>
            <h2 class="mt-1 text-2xl font-semibold text-slate-900">Welkom, {{ $user->name }}</h2>
            <p class="mt-2 text-sm text-slate-600 max-w-2xl">
                U bent ingelogd als praktijkmanager / admin. Deze omgeving is server-side afgeschermd van patiënten, tandartsen en tandartsassistenten.
            </p>
        </section>

        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5" aria-label="Actuele praktijkstatistieken">
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Geregistreerde accounts</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $totalUsers }}</p>
                <p class="mt-1 text-xs text-slate-500">Waarvan {{ $activeUsers }} actief</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Geconfigureerde rollen</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $roles->count() }}</p>
                <p class="mt-1 text-xs text-slate-500 truncate" title="{{ $roles->pluck('name')->join(', ') }}">
                    {{ $roles->pluck('name')->join(', ') ?: 'Geen rollen gevonden' }}
                </p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Bevestigde afspraken</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $confirmedAppointments }}</p>
                <p class="mt-1 text-xs text-slate-500">Totaal {{ $totalAppointments }} in database</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Beschikbare tijdsloten</p>
                <p class="mt-2 text-3xl font-semibold text-mint-700">{{ $bookableSlotsCount }}</p>
                <p class="mt-1 text-xs text-slate-500">Vrij en in de toekomst boekbaar</p>
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-base font-semibold text-slate-900">Rollenoverzicht</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Actuele verdeling van gebruikersaccounts per rol uit de database.</p>
                </div>
                @if ($usersWithoutRole > 0)
                    <span class="inline-flex items-center self-start sm:self-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-800 border border-amber-200">
                        {{ $usersWithoutRole }} account(s) zonder rol
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Rol</th>
                            <th class="px-6 py-3">Slug</th>
                            <th class="px-6 py-3">Aantal gebruikers</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @forelse ($roles as $role)
                            <tr>
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $role->name }}</td>
                                <td class="px-6 py-3.5">
                                    <code class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">{{ $role->slug }}</code>
                                </td>
                                <td class="px-6 py-3.5 text-slate-700">{{ $role->users_count }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-6 text-center text-slate-500">
                                    Er zijn nog geen rollen geconfigureerd in de database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
