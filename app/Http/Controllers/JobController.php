<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Notifications\JobStatusUpdated;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->only(['status', 'company', 'source', 'deadline_before']);

        $jobs = Auth::user()->jobs()
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['company'] ?? null, fn ($query, $company) => $query->where('company', 'like', '%'.$company.'%'))
            ->when($filters['source'] ?? null, fn ($query, $source) => $query->where('source', 'like', '%'.$source.'%'))
            ->when($filters['deadline_before'] ?? null, fn ($query, $deadline) => $query->whereDate('deadline', '<=', $deadline))
            ->orderBy('deadline')
            ->orderByDesc('created_at')
            ->paginate(12);

        $summary = Auth::user()->jobs()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('jobs.index', [
            'jobs' => $jobs,
            'statuses' => Job::statuses(),
            'filters' => $filters,
            'summary' => $summary,
        ]);
    }

    public function create()
    {
        return view('jobs.create', [
            'job' => new Job,
            'statuses' => Job::statuses(),
        ]);
    }

    public function store(Request $request)
    {
        Auth::user()->jobs()->create($this->validateJob($request));

        return redirect()->route('jobs.index')->with('success', 'Job ajouté avec succès.');
    }

    public function show(Job $job)
    {
        $this->ensureCanAccess($job);

        return view('jobs.show', [
            'job' => $job,
            'statuses' => Job::statuses(),
        ]);
    }

    public function edit(Job $job)
    {
        $this->ensureCanAccess($job);

        return view('jobs.edit', [
            'job' => $job,
            'statuses' => Job::statuses(),
        ]);
    }

    public function update(Request $request, Job $job)
    {
        $this->ensureCanAccess($job);

        $oldStatus = $job->status;
        $job->update($this->validateJob($request, $job));

        if ($oldStatus !== $job->status) {
            Auth::user()->notify(new JobStatusUpdated($job, $oldStatus));
        }

        return redirect()->route('jobs.index')->with('success', 'Job mis à jour avec succès.');
    }

    public function destroy(Job $job)
    {
        $this->ensureCanAccess($job);

        $job->delete();

        return redirect()->route('jobs.index')->with('success', 'Job supprimé avec succès.');
    }

    public function exportCsv(Request $request)
    {
        $filters = $request->only(['status', 'company', 'source', 'deadline_before']);
        $jobs = $this->filterJobs(Auth::user()->jobs(), $filters)->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="job_tracker_export.csv"',
        ];

        return Response::stream(function () use ($jobs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Titre', 'Entreprise', 'Statut', 'Source', 'Lien', 'Deadline', 'Date d\'application', 'Notes']);

            foreach ($jobs as $job) {
                fputcsv($handle, [
                    $job->title,
                    $job->company,
                    $job->status_label,
                    $job->source,
                    $job->link,
                    optional($job->deadline)->format('d/m/Y'),
                    optional($job->applied_at)->format('d/m/Y'),
                    $job->notes,
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $filters = $request->only(['status', 'company', 'source', 'deadline_before']);
        $jobs = $this->filterJobs(Auth::user()->jobs(), $filters)->get();

        $pdf = Pdf::loadView('jobs.pdf', [
            'jobs' => $jobs,
            'statuses' => Job::statuses(),
        ]);

        return $pdf->download('job_tracker_export.pdf');
    }

    protected function validateJob(Request $request, ?Job $job = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:'.implode(',', array_keys(Job::statuses()))],
            'source' => ['nullable', 'string', 'max:255'],
            'link' => ['nullable', 'url', 'max:2048'],
            'deadline' => ['nullable', 'date'],
            'applied_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    protected function ensureCanAccess(Job $job): void
    {
        abort_if($job->user_id !== Auth::id(), 403);
    }

    protected function filterJobs($query, array $filters)
    {
        return $query
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['company'] ?? null, fn ($query, $company) => $query->where('company', 'like', '%'.$company.'%'))
            ->when($filters['source'] ?? null, fn ($query, $source) => $query->where('source', 'like', '%'.$source.'%'))
            ->when($filters['deadline_before'] ?? null, fn ($query, $deadline) => $query->whereDate('deadline', '<=', $deadline));
    }
}
