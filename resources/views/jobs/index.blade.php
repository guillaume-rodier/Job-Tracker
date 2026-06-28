@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <section class="rounded-xl bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900">Job tracker</h1>
                    <p class="mt-1 text-sm text-slate-500">Organisez vos candidatures, deadlines et statuts.</p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('jobs.export.csv', request()->query()) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Exporter CSV</a>
                    <a href="{{ route('jobs.export.pdf', request()->query()) }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Exporter PDF</a>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <div class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4">
                    <p class="text-sm text-slate-500">Total</p>
                    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $jobs->total() }}</p>
                </div>
                @foreach($statuses as $status => $label)
                    <div class="rounded-2xl border border-slate-200 bg-white px-5 py-4">
                        <p class="text-sm text-slate-500">{{ $label }}</p>
                        <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $summary[$status] ?? 0 }}</p>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-xl bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-900">Filtres avancés</h2>
            <form method="GET" action="{{ route('jobs.index') }}" class="mt-4 grid gap-4 lg:grid-cols-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700" for="status">Statut</label>
                    <select id="status" name="status" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200">
                        <option value="">Tous</option>
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? null) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700" for="company">Entreprise</label>
                    <input id="company" name="company" value="{{ $filters['company'] ?? '' }}" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700" for="source">Source</label>
                    <input id="source" name="source" value="{{ $filters['source'] ?? '' }}" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700" for="deadline_before">Deadline avant</label>
                    <input id="deadline_before" name="deadline_before" type="date" value="{{ $filters['deadline_before'] ?? '' }}" class="mt-1 block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
                </div>

                <div class="lg:col-span-4 flex flex-wrap gap-3">
                    <button type="submit" class="rounded-md bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">Appliquer</button>
                    <a href="{{ route('jobs.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Réinitialiser</a>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-xl bg-white shadow-sm">
            <div class="w-full overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Titre</th>
                            <th class="px-4 py-3">Entreprise</th>
                            <th class="px-4 py-3">Statut</th>
                            <th class="px-4 py-3">Deadline</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($jobs as $job)
                            <tr>
                                <td class="px-4 py-4 font-medium text-slate-900">{{ $job->title }}</td>
                                <td class="px-4 py-4">{{ $job->company ?? '–' }}</td>
                                <td class="px-4 py-4 text-slate-600">{{ $job->status_label }}</td>
                                <td class="px-4 py-4">{{ optional($job->deadline)->format('d/m/Y') ?? '–' }}</td>
                                <td class="px-4 py-4 space-x-2">
                                    <a href="{{ route('jobs.show', $job) }}" class="rounded-md bg-slate-100 px-3 py-2 text-xs font-medium text-slate-700 hover:bg-slate-200">Voir</a>
                                    <a href="{{ route('jobs.edit', $job) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-xs font-medium text-white hover:bg-indigo-700">Modifier</a>
                                    <form action="{{ route('jobs.destroy', $job) }}" method="POST" class="inline-block" onsubmit="return confirm('Supprimer ce job ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-md bg-rose-600 px-3 py-2 text-xs font-medium text-white hover:bg-rose-700">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">Aucun job trouvé. Créez-en un nouveau.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="mt-4">{{ $jobs->withQueryString()->links() }}</div>
    </div>
@endsection
