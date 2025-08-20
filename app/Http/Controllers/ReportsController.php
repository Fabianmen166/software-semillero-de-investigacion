<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\View\View;

class ReportsController extends Controller
{
    public function projectsByPhase(Request $request)
    {
        $groups = Group::orderBy('name')->get(['id','name']);

        $query = Project::with('group');

        if ($gid = $request->integer('group_id')) {
            $query->where('group_id', $gid);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($q = trim((string) $request->get('q'))) {
            $query->where(function ($qq) use ($q) {
                $qq->where('title', 'like', "%{$q}%")
                   ->orWhere('phase', 'like', "%{$q}%")
                   ->orWhere('status', 'like', "%{$q}%")
                   ->orWhereHas('group', function ($g) use ($q) {
                       $g->where('name', 'like', "%{$q}%");
                   });
            });
        }

        $projects = $query->orderBy('title')->get(['id','title','phase','status','group_id']);

        // Summary counts by phase
        $summary = $projects->groupBy('phase')->map->count()->sortKeys();

        if ($request->get('export') === 'csv') {
            $filename = 'reporte_proyectos_por_fase.csv';
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            $callback = function () use ($projects, $summary) {
                $out = fopen('php://output', 'w');
                // UTF-8 BOM for Excel compatibility
                fwrite($out, "\xEF\xBB\xBF");

                fputcsv($out, ['Resumen por fase']);
                fputcsv($out, ['Fase', 'Cantidad']);
                foreach ($summary as $phase => $count) {
                    fputcsv($out, [$phase, $count]);
                }
                fputcsv($out, []);

                fputcsv($out, ['Detalle de proyectos']);
                fputcsv($out, ['Título','Semillero','Fase','Estado']);
                foreach ($projects as $p) {
                    fputcsv($out, [
                        $p->title,
                        optional($p->group)->name,
                        $p->phase,
                        $p->status,
                    ]);
                }
                fclose($out);
            };

            return Response::stream($callback, 200, $headers);
        }

        // Distinct phases and statuses for filters
        $phases = Project::query()->select('phase')->distinct()->orderBy('phase')->pluck('phase');
        $statuses = Project::query()->select('status')->distinct()->orderBy('status')->pluck('status');

        return view('reports.projects_phase', [
            'groups' => $groups,
            'projects' => $projects,
            'summary' => $summary,
            'phases' => $phases,
            'statuses' => $statuses,
            'filters' => [
                'group_id' => $gid,
                'status' => $status,
                'q' => $q ?? null,
            ],
        ]);
    }
}
