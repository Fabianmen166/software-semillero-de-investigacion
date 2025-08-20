<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8"/>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 20px; margin-bottom: 4px; }
        h2 { font-size: 14px; margin-top: 18px; margin-bottom: 6px; }
        .muted { color: #555; }
        .table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .table th, .table td { border: 1px solid #ddd; padding: 6px; vertical-align: top; }
        .table th { background: #f5f5f5; text-align: left; }
    </style>
</head>
<body>
    <h1>Proyecto: {{ $project->title }}</h1>
    <div class="muted">Semillero: {{ $project->group?->name ?? '—' }}</div>
    @if($project->group?->director)
        <div class="muted">Director(a) del semillero: {{ $project->group->director->name }}</div>
    @endif

    <h2>Información general</h2>
    <table class="table">
        <tr>
            <th>Título</th>
            <td>{{ $project->title }}</td>
        </tr>
        <tr>
            <th>Semillero</th>
            <td>{{ $project->group?->name ?? '—' }}</td>
        </tr>
        <tr>
            <th>Fase actual</th>
            <td>{{ ucfirst($project->phase) }}</td>
        </tr>
        <tr>
            <th>Estado</th>
            <td>{{ ucfirst($project->status) }}</td>
        </tr>
    </table>

    @if($project->description)
        <h2>Descripción</h2>
        <div>{{ $project->description }}</div>
    @endif

    @if($project->relationLoaded('members') && $project->members->count())
        <h2>Integrantes del proyecto</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Aprendiz</th>
                </tr>
            </thead>
            <tbody>
                @foreach($project->members as $i => $pm)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $pm->groupMember?->user?->name ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if($project->relationLoaded('phases') && $project->phases->count())
        <h2>Historial de fases</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Fase</th>
                    <th>Descripción</th>
                    <th>Fecha</th>
                    <th>Integrantes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($project->phases as $i => $ph)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ ucfirst($ph->phase) }}</td>
                        <td>{{ $ph->description }}</td>
                        <td>{{ optional($ph->created_at)->format('Y-m-d H:i') }}</td>
                        <td>
                            @if($ph->relationLoaded('members') && $ph->members->count())
                                {{ $ph->members->map(fn($m) => $m->user?->name)->filter()->join(', ') }}
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
