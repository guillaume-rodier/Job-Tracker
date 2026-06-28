<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-4">
        <label class="block text-sm font-medium text-slate-700" for="title">Titre</label>
        <input id="title" name="title" value="{{ old('title', $job->title) }}" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
        @error('title')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="space-y-4">
        <label class="block text-sm font-medium text-slate-700" for="company">Entreprise</label>
        <input id="company" name="company" value="{{ old('company', $job->company) }}" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
        @error('company')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-4">
        <label class="block text-sm font-medium text-slate-700" for="status">Statut</label>
        <select id="status" name="status" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200">
            @foreach($statuses as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $job->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="space-y-4">
        <label class="block text-sm font-medium text-slate-700" for="source">Source</label>
        <input id="source" name="source" value="{{ old('source', $job->source) }}" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
        @error('source')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-2">
    <div class="space-y-4">
        <label class="block text-sm font-medium text-slate-700" for="link">Lien</label>
        <input id="link" name="link" value="{{ old('link', $job->link) }}" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
        @error('link')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="space-y-4">
            <label class="block text-sm font-medium text-slate-700" for="deadline">Deadline</label>
            <input id="deadline" name="deadline" type="date" value="{{ old('deadline', optional($job->deadline)->format('Y-m-d')) }}" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
            @error('deadline')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="space-y-4">
            <label class="block text-sm font-medium text-slate-700" for="applied_at">Date d'application</label>
            <input id="applied_at" name="applied_at" type="date" value="{{ old('applied_at', optional($job->applied_at)->format('Y-m-d')) }}" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200" />
            @error('applied_at')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
    </div>
</div>

<div class="space-y-4">
    <label class="block text-sm font-medium text-slate-700" for="notes">Notes</label>
    <textarea id="notes" name="notes" rows="6" class="block w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-slate-900 focus:outline-none focus:ring-2 focus:ring-slate-200">{{ old('notes', $job->notes) }}</textarea>
    @error('notes')<p class="text-sm text-rose-600">{{ $message }}</p>@enderror
</div>
