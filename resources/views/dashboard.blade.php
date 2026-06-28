@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="rounded-xl bg-white p-6 shadow-sm">
            <h1 class="text-2xl font-semibold text-slate-900">Tableau de bord</h1>
            <p class="mt-1 text-sm text-slate-500">Vue d’ensemble des candidatures, des deadlines et des statuts.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4">
                <p class="text-sm text-slate-500">Total des candidatures</p>
                <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $totalJobs }}</p>
            </div>
            @foreach(['open' => 'Open', 'applied' => 'Applied', 'interview' => 'Interview', 'offer' => 'Offer', 'rejected' => 'Rejected'] as $status => $label)
                <div class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                    <p class="text-sm text-slate-500">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $statusCounts[$status] ?? 0 }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-xl bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-lg font-semibold text-slate-900">Deadlines à venir</h2>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase text-slate-600">7 jours</span>
                </div>
                <div class="mt-4 space-y-4">
                    @forelse($dueSoon as $job)
                        <article class="rounded-2xl border border-slate-200 p-4">
                            <h3 class="text-base font-semibold text-slate-900">{{ $job->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $job->company ?? 'Entreprise non indiquée' }}</p>
                            <p class="mt-2 text-sm text-slate-600">Deadline : {{ $job->deadline->format('d/m/Y') }}</p>
                        </article>
                    @empty
                        <p class="text-sm text-slate-500">Aucune deadline dans les 7 prochains jours.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-xl bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-slate-900">Dernières candidatures</h2>
                <div class="mt-4 space-y-4">
                    @forelse($recentJobs as $job)
                        <article class="rounded-2xl border border-slate-200 p-4">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="text-base font-semibold text-slate-900">{{ $job->title }}</h3>
                                    <p class="mt-1 text-sm text-slate-500">{{ $job->company ?? '—' }}</p>
                                </div>
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold uppercase text-slate-600">{{ $job->status_label }}</span>
                            </div>
                        </article>
                    @empty
                        <p class="text-sm text-slate-500">Aucune candidature récente.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Top sources</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($sourceCounts as $source => $count)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4">
                        <p class="text-sm text-slate-500">{{ $source ?: 'Non précisé' }}</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $count }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Aucune source enregistrée.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
