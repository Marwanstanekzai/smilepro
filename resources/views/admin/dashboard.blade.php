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

        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5" aria-label="Systeemoverzicht">
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Geregistreerde accounts</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $totalUsers }}</p>
                <p class="mt-1 text-xs text-slate-500">Waarvan {{ $activeUsers }} actief</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Geconfigureerde rollen</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $roles->count() }}</p>
                <p class="mt-1 text-xs text-slate-500">Admin, Tandarts, Assistent en Patiënt</p>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Toegangsbeveiliging</p>
                <p class="mt-2 text-xl font-semibold text-mint-700">Server-side actief</p>
                <p class="mt-1 text-xs text-slate-500">Rol-middleware & gehashte wachtwoorden</p>
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-900">Rollenoverzicht</h3>
                <p class="mt-0.5 text-xs text-slate-500">Actuele verdeling van gebruikersaccounts per rol in de database.</p>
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
                        @foreach ($roles as $role)
                            <tr>
                                <td class="px-6 py-3.5 font-medium text-slate-900">{{ $role->name }}</td>
                                <td class="px-6 py-3.5">
                                    <code class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">{{ $role->slug }}</code>
                                </td>
                                <td class="px-6 py-3.5 text-slate-700">{{ $role->users_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
