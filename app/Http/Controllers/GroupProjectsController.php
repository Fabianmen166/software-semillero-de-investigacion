<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Project;
use App\Models\GroupMember;
use App\Models\ProjectMember;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupProjectsController extends Controller
{
    public function index(Group $group): View
    {
        $projects = $group->projects()->latest('id')->get();
        return view('projects.index', compact('group', 'projects'));
    }

    public function create(Group $group): View
    {
        return view('projects.create', compact('group'));
    }

    public function store(Request $request, Group $group): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'phase' => ['required','in:propuesta,implantacion'],
            'status' => ['required','in:activo,inactivo,completado'],
            'member_ids' => ['nullable','array'],
            'member_ids.*' => ['integer','exists:group_members,id'],
        ]);

        $memberIds = (array) ($data['member_ids'] ?? []);
        unset($data['member_ids']);

        $project = $group->projects()->create($data);

        if (!empty($memberIds)) {
            $validIds = GroupMember::where('group_id', $group->id)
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

        return redirect()->route('projects.index')->with('status', 'Proyecto creado.');
    }

    public function edit(Project $project): View
    {
        $group = $project->group; // para breadcrumbs/botones
        return view('projects.edit', compact('group','project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'phase' => ['required','in:propuesta,implantacion'],
            'status' => ['required','in:activo,inactivo,completado'],
            'member_ids' => ['nullable','array'],
            'member_ids.*' => ['integer','exists:group_members,id'],
        ]);

        $memberIds = (array) ($data['member_ids'] ?? []);
        unset($data['member_ids']);

        $project->update($data);

        // Sync members limited to the project's group
        $validIds = \App\Models\GroupMember::where('group_id', $project->group_id)
            ->whereIn('id', $memberIds)
            ->pluck('id')
            ->all();

        // Build pivot payload
        $sync = [];
        foreach ($validIds as $gmId) {
            $sync[] = ['project_id' => $project->id, 'group_member_id' => $gmId];
        }
        // Use direct table to sync unique pairs
        \App\Models\ProjectMember::where('project_id', $project->id)->delete();
        foreach ($validIds as $gmId) {
            \App\Models\ProjectMember::firstOrCreate([
                'project_id' => $project->id,
                'group_member_id' => $gmId,
            ]);
        }

        return redirect()->route('projects.index')->with('status', 'Proyecto actualizado.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();
        return redirect()->route('projects.index')->with('status', 'Proyecto eliminado.');
    }
}
