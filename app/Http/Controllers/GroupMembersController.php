<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GroupMembersController extends Controller
{
    /**
     * Store a newly added apprentice to the group.
     */
    public function store(Request $request, Group $group): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        $user = User::findOrFail($data['user_id']);
        if ($user->role !== 'aprendiz') {
            return back()->with('status', 'Solo puedes agregar usuarios con rol Aprendiz');
        }

        // Check if already active member
        $exists = GroupMember::where('group_id', $group->id)
            ->where('user_id', $user->id)
            ->where('status', 'activo')
            ->exists();
        if ($exists) {
            return back()->with('status', 'El aprendiz ya pertenece a este semillero.');
        }

        // If had previous inactive membership, create a new active record to keep history
        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $user->id,
            'status' => 'activo',
            'start_date' => now(),
        ]);

        return redirect()->route('groups.index')->with('status', 'Aprendiz agregado al semillero');
    }

    /**
     * Mark membership as inactive (do not hard delete to keep history).
     */
    public function destroy(Group $group, GroupMember $member): RedirectResponse
    {
        if ($member->group_id !== $group->id) {
            abort(404);
        }

        $member->update([
            'status' => 'inactivo',
            'end_date' => now(),
        ]);

        return redirect()->route('groups.index')->with('status', 'Aprendiz removido del semillero');
    }
}
