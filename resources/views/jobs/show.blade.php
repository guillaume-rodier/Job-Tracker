@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900">{{ $job->title }}</h1>
                    <p class="mt-1 text-sm text-slate-500">{{ $job->company ?? 'Entreprise inconnue' }}</p>
                </div>
                <div class="space-x-2">
                    <a href="{{ route('jobs.edit', $job) }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">Modifier</a>
                    <a href="{{ route('jobs.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Retour</a>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Détails</h2>
                <dl class="mt-4 space-y-4 text-sm text-slate-700">
                    <div class="grid grid-cols-2 gap-4">
                        <dt class="font-medium text-slate-600">Statut</dt>
                        <dd>{{ $statuses[$job->status] ?? $job->status }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <dt class="font-medium text-slate-600">Source</dt>
                        <dd>{{ $job->source ?? '–' }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <dt class="font-medium text-slate-600">Deadline</dt>
                        <dd>{{ optional($job->deadline)->format('d/m/Y') ?? '–' }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <dt class="font-medium text-slate-600">Date appliquée</dt>
                        <dd>{{ optional($job->applied_at)->format('d/m/Y') ?? '–' }}</dd>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <dt class="font-medium text-slate-600">Lien</dt>
                        <dd>
                            @if($job->link)
                                <a href="{{ $job->link }}" class="text-indigo-600 hover:text-indigo-800" target="_blank" rel="noopener noreferrer">Voir l’offre</a>
                            @else
                                –
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Notes</h2>
                <p class="mt-4 whitespace-pre-line text-sm leading-6 text-slate-700">{{ $job->notes ?: 'Aucune note ajoutée.' }}</p>
            </section>
        </div>
    </div>
@endsection
