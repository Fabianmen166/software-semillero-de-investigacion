<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Project;
use App\Models\GroupMember;
use App\Models\ProjectMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;

class ProjectsController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::with('group')->latest('id');

        if ($term = trim((string) $request->get('q'))) {
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                  ->orWhere('phase', 'like', "%{$term}%")
                  ->orWhere('status', 'like', "%{$term}%")
                  ->orWhereHas('group', function ($g) use ($term) {
                      $g->where('name', 'like', "%{$term}%");
                  });
            });
        }

        if ($request->get('export') === 'csv') {
            $filename = 'proyectos.csv';
            return response()->streamDownload(function () use ($query) {
                $out = fopen('php://output', 'w');
                // UTF-8 BOM for Excel
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, ['Título','Semillero','Fase','Estado']);
                foreach ($query->orderBy('title')->get() as $p) {
                    fputcsv($out, [
                        $p->title,
                        optional($p->group)->name,
                        $p->phase,
                        $p->status,
                    ]);
                }
                fclose($out);
            }, $filename, [
                'Content-Type' => 'text/csv; charset=UTF-8'
            ]);
        }

        $projects = $query->paginate(10)->appends(['q' => $request->get('q')]);

        return view('projects.index', compact('projects'));
    }

    public function create(): View
    {
        $groups = Group::orderBy('name')->get(['id','name']);
        return view('projects.create', compact('groups'));
    }

    public function pdf(Project $project)
    {
        $project->load(['group.director', 'phases.members.user', 'members.groupMember.user']);
        $pdf = Pdf::loadView('projects.pdf', [
            'project' => $project,
        ])->setPaper('a4');

        $filename = 'proyecto_'.strtolower(preg_replace('/[^a-z0-9]+/i', '_', $project->title)).'.pdf';
        return $pdf->download($filename);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'group_id' => ['required','exists:groups,id'],
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'phase' => ['required','in:propuesta,analisis,diseno,desarrollo,prueba,implantacion'],
            'status' => ['required','in:activo,inactivo,completado'],
            'member_ids' => ['nullable','array'],
            'member_ids.*' => ['integer','exists:group_members,id'],
        ]);

        $memberIds = (array) ($data['member_ids'] ?? []);
        unset($data['member_ids']);

        $project = Project::create($data);

        if (!empty($memberIds)) {
            // Keep only members belonging to the selected group
            $validIds = GroupMember::where('group_id', $project->group_id)
                ->whereIn('id', $memberIds)
                ->pluck('id')
                ->all();

            foreach ($validIds as $gmId) {
                ProjectMember::firstOrCreate([
                    'project_id' => $project->id,
                    'group_member_id' => $gmId,
                ]);
            }
        }

        return redirect()->route('projects.index')
            ->with('status', 'Proyecto creado.');
    }

    public function activeMembersByGroup(Group $group)
    {
        // Authorization: directora or the group's director
        $user = auth()->user();
        abort_unless($user && ($user->role === 'directora' || $group->director_id === $user->id), 403);

        $members = $group->members()
            ->where('status', 'activo')
            ->with('user:id,name')
            ->get()
            ->sortBy(fn($m) => strtolower($m->user?->name ?? ''))
            ->values()
            ->map(fn($m) => [
                'id' => $m->id, // group_member_id
                'name' => $m->user?->name,
            ]);

        return response()->json($members);
    }
}
