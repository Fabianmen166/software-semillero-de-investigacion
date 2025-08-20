<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Contracts\View\View;

class ApprenticeController extends Controller
{
    public function index(Request $request): View
    {
        $userId = Auth::id();

        // Groups where the apprentice is a member
        $groups = Group::with('director')
            ->whereHas('members', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->orderBy('name')
            ->get(['id','name','director_id']);

        // Projects where the apprentice participates (via ProjectMember -> GroupMember)
        $projects = Project::with(['group','phases' => function($q){ $q->orderBy('start_date'); }])
            ->whereHas('members.groupMember', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->orderBy('title')
            ->get(['id','title','group_id','phase','status']);

        return view('apprentice.index', compact('groups','projects'));
    }
}
