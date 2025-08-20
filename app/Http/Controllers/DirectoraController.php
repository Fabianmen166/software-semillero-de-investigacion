<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\Project;
use App\Models\GroupMember;
use Illuminate\View\View;

class DirectoraController extends Controller
{
    public function index(): View
    {
        $stats = [
            'groups' => Group::count(),
            'projects' => Project::count(),
            'members' => GroupMember::count(),
        ];

        $latestGroups = Group::with('director')->latest()->take(5)->get();

        return view('directora.home', compact('stats', 'latestGroups'));
    }
}
