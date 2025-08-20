<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\Project;
use App\Models\ProjectMember;
use App\Models\ProjectPhase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;

class DirectorGrupoProjectsController extends Controller
{
    public function index(Request $request): View
    {
        $userId = Auth::id();

        $projects = Project::with(['group'])
            ->whereHas('group', fn($q) => $q->where('director_id', $userId))
            ->orderByDesc('id')
            ->paginate(10);

        return view('director_grupo.projects.index', compact('projects'));
    }

    public function show(Project $project): View
    {
        // Authorize: only director of the group can view
        abort_unless(optional($project->group)->director_id === Auth::id(), 403);

        $project->load(['group.director', 'group.members.user', 'members.groupMember.user']);
        // Load phases ordered by start_date with members
        $project->load(['phases' => function ($q) {
            $q->with('members.user')->orderBy('start_date');
        }]);

        // Backfill: if project has no phases recorded yet, create current phase entry
        if ($project->phases->isEmpty()) {
            ProjectPhase::firstOrCreate(
                [
                    'project_id' => $project->id,
                    'phase' => $project->phase,
                ],
                [
                    'start_date' => Carbon::now(),
                ]
            );
            // Reload phases
            $project->load(['phases' => function ($q) {
                $q->with('members.user')->orderBy('start_date');
            }]);
        }

        return view('director_grupo.projects.show', compact('project'));
    }

    public function create(): View
    {
        // Only groups directed by current user
        $groups = Group::where('director_id', Auth::id())
            ->orderBy('name')
            ->get(['id','name']);

        return view('director_grupo.projects.create', compact('groups'));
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

        // Ensure the selected group belongs to this director
        $group = Group::where('id', $data['group_id'])
            ->where('director_id', Auth::id())
            ->firstOrFail();

        $memberIds = (array) ($data['member_ids'] ?? []);
        unset($data['member_ids']);

        $project = Project::create($data);

        // Ensure phase history is created for the initial phase
        $phase = ProjectPhase::firstOrCreate(
            [
                'project_id' => $project->id,
                'phase' => $project->phase,
            ],
            [
                'start_date' => Carbon::now(),
            ]
        );
        // If it existed without start_date, set it
        if (is_null($phase->start_date)) {
            $phase->start_date = Carbon::now();
            $phase->save();
        }

        if (!empty($memberIds)) {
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

        return redirect()->route('director_grupo.projects.index')
            ->with('status', 'Proyecto creado.');
    }

    public function edit(Project $project): View
    {
        abort_unless(optional($project->group)->director_id === Auth::id(), 403);
        // Load active members of the project's group for selection
        $groupMembers = GroupMember::where('group_id', $project->group_id)
            ->where('status', 'activo')
            ->with('user:id,name')
            ->get()
            ->sortBy(fn($m) => strtolower($m->user?->name ?? ''))
            ->map(fn($m) => [
                'id' => $m->id,
                'name' => $m->user?->name,
            ])->values();

        // Current selected project members (group_member_id)
        $selectedMemberIds = ProjectMember::where('project_id', $project->id)
            ->pluck('group_member_id')
            ->all();

        return view('director_grupo.projects.edit', compact('project', 'groupMembers', 'selectedMemberIds'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        abort_unless(optional($project->group)->director_id === Auth::id(), 403);

        $data = $request->validate([
            'phase' => ['required','in:propuesta,analisis,diseno,desarrollo,prueba,implantacion'],
            'status' => ['required','in:activo,inactivo,completado'],
            'member_ids' => ['nullable','array'],
            'member_ids.*' => ['integer','exists:group_members,id'],
        ]);

        $previousPhase = $project->phase;
        $project->update($data);

        if ($previousPhase !== $project->phase) {
            // Close previous open phase
            $prev = ProjectPhase::where('project_id', $project->id)
                ->where('phase', $previousPhase)
                ->whereNull('end_date')
                ->first();
            if ($prev) {
                $prev->end_date = Carbon::now();
                $prev->save();
            }

            // Open or ensure current phase exists with start_date
            $current = ProjectPhase::firstOrCreate(
                [
                    'project_id' => $project->id,
                    'phase' => $project->phase,
                ],
                [
                    'start_date' => Carbon::now(),
                ]
            );
            if (is_null($current->start_date)) {
                $current->start_date = Carbon::now();
                $current->save();
            }
        } else {
            // Ensure current phase record exists even if phase didn't change
            $exists = ProjectPhase::where('project_id', $project->id)
                ->where('phase', $project->phase)
                ->exists();
            if (!$exists) {
                ProjectPhase::create([
                    'project_id' => $project->id,
                    'phase' => $project->phase,
                    'start_date' => Carbon::now(),
                ]);
            }
        }

        // Sync project members limited to the project's group
        $requestedIds = (array) ($data['member_ids'] ?? []);
        // Filter to members that belong to the project's group and are active
        $validIds = GroupMember::where('group_id', $project->group_id)
            ->whereIn('id', $requestedIds)
            ->pluck('id')
            ->all();

        $currentIds = ProjectMember::where('project_id', $project->id)
            ->pluck('group_member_id')
            ->all();

        $toAdd = array_values(array_diff($validIds, $currentIds));
        $toRemove = array_values(array_diff($currentIds, $validIds));

        if (!empty($toRemove)) {
            ProjectMember::where('project_id', $project->id)
                ->whereIn('group_member_id', $toRemove)
                ->delete();
        }
        foreach ($toAdd as $gmId) {
            ProjectMember::firstOrCreate([
                'project_id' => $project->id,
                'group_member_id' => $gmId,
            ]);
        }

        return redirect()->route('director_grupo.projects.show', $project)
            ->with('status', 'Proyecto actualizado.');
    }

    public function addPhaseMember(Request $request, \App\Models\ProjectPhase $phase): RedirectResponse
    {
        // Authorization
        $phase->load('project.group');
        abort_unless(optional($phase->project?->group)->director_id === Auth::id(), 403);

        $data = $request->validate([
            'apprentice_name' => ['required','string','max:255'],
        ]);

        $groupId = $phase->project->group_id;

        // Find a group member by user's name within the same group (case-insensitive LIKE)
        $gm = \App\Models\GroupMember::where('group_id', $groupId)
            ->whereHas('user', function ($q) use ($data) {
                $term = trim($data['apprentice_name']);
                $q->where('name', 'like', $term)
                  ->orWhere('name', 'like', "%$term%")
                  ->orWhere('name', 'like', "%$term");
            })
            ->with('user')
            ->orderByRaw('LOWER((select name from users where users.id = group_members.user_id))')
            ->first();

        if (!$gm) {
            return back()->withErrors(['apprentice_name' => 'No se encontró un aprendiz de ese semillero con ese nombre.'])->withInput();
        }

        // Attach if not already attached
        if (!$phase->members()->where('group_member_id', $gm->id)->exists()) {
            $phase->members()->attach($gm->id);
        }

        return redirect()->route('director_grupo.projects.show', $phase->project)
            ->with('status', 'Aprendiz agregado a la fase.');
    }
}
