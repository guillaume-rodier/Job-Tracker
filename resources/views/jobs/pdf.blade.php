<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; color: #1f2937; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        th { background: #f8fafc; }
        h1 { font-size: 20px; margin-bottom: 0; }
        p { margin: 2px 0 0; color: #475569; }
    </style>
</head>
<body>
    <h1>Export des jobs</h1>
    <p>Liste des candidatures générée le {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Entreprise</th>
                <th>Statut</th>
                <th>Source</th>
                <th>Deadline</th>
                <th>Date appliquée</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jobs as $job)
                <tr>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->company ?? '–' }}</td>
                    <td>{{ $statuses[$job->status] ?? $job->status }}</td>
                    <td>{{ $job->source ?? '–' }}</td>
                    <td>{{ optional($job->deadline)->format('d/m/Y') ?? '–' }}</td>
                    <td>{{ optional($job->applied_at)->format('d/m/Y') ?? '–' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
