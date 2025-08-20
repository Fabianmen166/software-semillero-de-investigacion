<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\GroupMember;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DirectorGrupoGroupsController extends Controller
{
    public function index(Request $request): View
    {
        $userId = Auth::id();

        $groups = Group::withCount(['projects', 'members'])
            ->where('director_id', $userId)
            ->latest()
            ->paginate(10);

        return view('director_grupo.groups.index', compact('groups'));
    }

    public function members(Group $group): View
    {
        // Authorize ownership
        abort_unless($group->director_id === Auth::id(), 403);

        $group->load(['members.user']);

        return view('director_grupo.groups.members', compact('group'));
    }

    public function createMember(Group $group): View
    {
        abort_unless($group->director_id === Auth::id(), 403);

        // List of all apprentices to add
        $apprentices = User::where('role', 'aprendiz')->orderBy('name')->get();

        return view('director_grupo.groups.create_member', compact('group', 'apprentices'));
    }

    public function storeMember(Request $request, Group $group)
    {
        abort_unless($group->director_id === Auth::id(), 403);

        $validated = $request->validate([
            'user_id' => ['nullable','exists:users,id'],
            'apprentice_name' => ['nullable','string','max:255'],
        ]);

        // Priority: if user_id provided (from autocomplete selection), use it; else search by name
        $user = null;
        if (!empty($validated['user_id'])) {
            $user = User::where('id', $validated['user_id'])->where('role','aprendiz')->first();
            if (!$user) {
                return back()->withErrors(['apprentice_name' => 'El usuario seleccionado no es aprendiz.'])->withInput();
            }
        } else {
            $term = trim((string)($validated['apprentice_name'] ?? ''));
            if ($term === '') {
                return back()->withErrors(['apprentice_name' => 'Ingresa un nombre o selecciona un aprendiz.'])->withInput();
            }
            // Find apprentice user by name or email
            $user = User::where('role', 'aprendiz')
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%$term%")
                      ->orWhere('email', 'like', "%$term%");
                })
                ->orderByRaw('LOWER(name)')
                ->first();
            if (!$user) {
                return back()->withErrors(['apprentice_name' => 'No se encontró un aprendiz con ese término.'])->withInput();
            }
        }

        // Prevent duplicate membership
        $exists = GroupMember::where('group_id', $group->id)->where('user_id', $user->id)->exists();
        abort_if($exists, 422, 'El aprendiz ya pertenece a este semillero.');

        GroupMember::create([
            'group_id' => $group->id,
            'user_id' => $user->id,
            'status' => 'activo',
            'start_date' => now()->toDateString(),
        ]);

        return redirect()->route('director_grupo.groups.members', $group)->with('success', 'Integrante agregado.');
    }

    public function editMember(Group $group, GroupMember $member): View
    {
        abort_unless($group->director_id === Auth::id(), 403);
        abort_unless($member->group_id === $group->id, 404);

        return view('director_grupo.groups.edit_member', [
            'group' => $group,
            'member' => $member->load('user'),
        ]);
    }

    public function updateMember(Request $request, Group $group, GroupMember $member)
    {
        abort_unless($group->director_id === Auth::id(), 403);
        abort_unless($member->group_id === $group->id, 404);

        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','unique:users,email,'.$member->user_id],
        ]);

        $member->load('user');
        $member->user->update($data);

        return redirect()->route('director_grupo.groups.members', $group)->with('success', 'Datos del aprendiz actualizados.');
    }

    public function searchApprentices(Request $request, Group $group)
    {
        // Only director of the group can search
        abort_unless($group->director_id === Auth::id(), 403);

        $q = trim((string)$request->get('q', ''));
        $limit = (int)($request->get('limit', 10));

        if ($q === '') {
            return response()->json([]);
        }

        $results = User::where('role', 'aprendiz')
            ->where(function($w) use ($q) {
                $w->where('name', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%");
            })
            ->whereNotExists(function($sub) use ($group) {
                $sub->selectRaw('1')
                    ->from('group_members as gm')
                    ->whereColumn('gm.user_id', 'users.id')
                    ->where('gm.group_id', $group->id);
            })
            ->orderByRaw('LOWER(name)')
            ->limit($limit)
            ->get(['id','name','email']);

        return response()->json($results);
    }

    public function destroyMember(Group $group, GroupMember $member)
    {
        abort_unless($group->director_id === Auth::id(), 403);
        abort_unless($member->group_id === $group->id, 404);

        $member->delete();

        return redirect()->route('director_grupo.groups.members', $group)->with('success', 'Integrante eliminado.');
    }
}
