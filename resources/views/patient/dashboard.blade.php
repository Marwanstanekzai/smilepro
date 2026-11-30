@extends('layouts.portal')

@section('title', 'Patiëntdashboard – SmilePro')
@section('portal_badge', 'Patiëntportaal')

@section('content')
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">Mijn SmilePro</p>
        <h1 class="mt-1 text-2xl font-semibold text-slate-900">Welkom, {{ $user->name }}</h1>
        <p class="mt-2 text-sm text-slate-600 max-w-2xl">
            Dit is uw persoonlijke patiëntomgeving. Vanuit dit portaal worden uw eigen afspraken, persoonlijke gegevens, facturen en berichten beheerd.
        </p>
    </div>
@endsection
