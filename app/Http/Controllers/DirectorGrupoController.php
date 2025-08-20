<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Project;
use App\Models\GroupMember;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DirectorGrupoController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        // Grupos del director
        $groupsQuery = Group::where('director_id', $userId);
        $groupsCount = (clone $groupsQuery)->count();

        // Proyectos pertenecientes a los grupos del director
        $projectsCount = Project::whereIn('group_id', (clone $groupsQuery)->pluck('id'))->count();

        // Miembros en los grupos del director
        $membersCount = GroupMember::whereIn('group_id', (clone $groupsQuery)->pluck('id'))->count();

        $stats = [
            'groups' => $groupsCount,
            'projects' => $projectsCount,
            'members' => $membersCount,
        ];

        $latestGroups = (clone $groupsQuery)->with('director')->latest()->take(5)->get();

        return view('director_grupo.home', compact('stats', 'latestGroups'));
    }
}
