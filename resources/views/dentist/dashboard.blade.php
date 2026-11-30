@extends('layouts.portal')

@section('title', 'Tandartsomgeving – SmilePro')
@section('portal_badge', 'Tandartsomgeving')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">SmilePro Behandelaar</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-900">Welkom, {{ $user->name }}</h1>
        <p class="mt-2 text-sm text-slate-600 max-w-2xl">
            Dit is uw beveiligde tandartsomgeving voor agenda, beschikbaarheid, patiëntinformatie en behandelingen.
        </p>
    </div>
@endsection
