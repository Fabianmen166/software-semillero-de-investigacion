<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GroupsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $groups = Group::with(['director','members.user'])->latest()->paginate(10);
        return view('groups.index', compact('groups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $directores = User::where('role', 'director_grupo')->orderBy('name')->get();
        $aprendices = User::where('role', 'aprendiz')->orderBy('name')->get();
        return view('groups.create', compact('directores', 'aprendices'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'director_id' => ['nullable', 'exists:users,id'],
            'apprentices' => ['nullable', 'array'],
            'apprentices.*' => ['integer', 'exists:users,id'],
        ]);

        $group = Group::create(collect($data)->only(['name','description','director_id'])->toArray());

        // Opcional: agregar aprendices seleccionados al crear
        if (!empty($data['apprentices'])) {
            $users = User::whereIn('id', $data['apprentices'])->where('role', 'aprendiz')->get();
            foreach ($users as $user) {
                \App\Models\GroupMember::create([
                    'group_id' => $group->id,
                    'user_id' => $user->id,
                    'status' => 'activo',
                    'start_date' => now(),
                ]);
            }
        }
        return redirect()->route('groups.index')->with('status', 'Grupo creado correctamente');
    }

    /**
     * Viewing a single semillero is disabled.
     */
    public function show(Group $group)
    {
        abort(404);
    }

    /**
     * Editing a semillero is disabled.
     */
    public function edit(Group $group)
    {
        $directores = User::where('role', 'director_grupo')->orderBy('name')->get();
        $aprendices = User::where('role', 'aprendiz')->orderBy('name')->get();
        $group->load('members.user');
        return view('groups.edit', compact('group','directores','aprendices'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Group $group): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'director_id' => ['nullable', 'exists:users,id'],
            'apprentices' => ['nullable', 'array'],
            'apprentices.*' => ['integer', 'exists:users,id'],
        ]);

        $group->update(collect($data)->only(['name','description','director_id'])->toArray());

        // Sincronizar aprendices del semillero si vienen en la solicitud
        $selected = collect($data['apprentices'] ?? []);
        if ($selected !== null) {
            // Asegurar solo usuarios con rol aprendiz
            $validIds = User::whereIn('id', $selected)->where('role', 'aprendiz')->pluck('id');

            $currentIds = $group->members()->pluck('user_id');
            $toAdd = $validIds->diff($currentIds);
            $toRemove = $currentIds->diff($validIds);

            foreach ($toAdd as $uid) {
                \App\Models\GroupMember::create([
                    'group_id' => $group->id,
                    'user_id' => $uid,
                    'status' => 'activo',
                    'start_date' => now(),
                ]);
            }

            if ($toRemove->isNotEmpty()) {
                \App\Models\GroupMember::where('group_id', $group->id)
                    ->whereIn('user_id', $toRemove)->delete();
            }
        }
        return redirect()->route('groups.index')->with('status', 'Grupo actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Group $group): RedirectResponse
    {
        $group->delete();
        return redirect()->route('groups.index')->with('status', 'Grupo eliminado');
    }
}
