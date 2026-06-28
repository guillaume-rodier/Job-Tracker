@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-slate-900">Ajouter un job</h1>
            <p class="mt-1 text-sm text-slate-500">Enregistrez une nouvelle candidature ou une opportunité à suivre.</p>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <form action="{{ route('jobs.store') }}" method="POST" class="space-y-6">
                @csrf

                @include('jobs.form', ['job' => $job, 'statuses' => $statuses])

                <div class="flex items-center gap-3">
                    <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Enregistrer</button>
                    <a href="{{ route('jobs.index') }}" class="text-sm text-slate-500 hover:text-slate-900">Annuler</a>
                </div>
            </form>
        </div>
    </div>
@endsection
