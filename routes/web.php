<?php

use Illuminate\Support\Facades\Route;

// Ensure shallow 'projects/{project}' routes don't match 'create'
Route::pattern('project', '[0-9]+');

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Endpoint común para listar integrantes activos por semillero (usado por Directora y Director de Grupo)
    Route::get('groups/{group}/members/active', [\App\Http\Controllers\ProjectsController::class, 'activeMembersByGroup'])
        ->name('groups.members.active');

    // Calendario de eventos (lectura para todos los autenticados)
    Route::get('calendar', [\App\Http\Controllers\EventsController::class, 'calendar'])->name('events.calendar');
    Route::get('calendar/feed', [\App\Http\Controllers\EventsController::class, 'feed'])->name('events.feed');
});

// Zonas por rol
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', 'role:directora'])
    ->group(function () {
        Route::get('/directora', [\App\Http\Controllers\DirectoraController::class, 'index'])->name('directora.home');

        // CRUD de grupos/semilleros (solo Directora) sin ver
        Route::resource('groups', \App\Http\Controllers\GroupsController::class)
            ->except(['show']);

        // Proyectos del semillero (solo Directora)
        Route::resource('groups.projects', \App\Http\Controllers\GroupProjectsController::class)
            ->except(['show'])
            ->shallow();

        // Proyectos (solo Directora)
        Route::get('projects', [\App\Http\Controllers\ProjectsController::class, 'index'])->name('projects.index');
        Route::get('projects/create', [\App\Http\Controllers\ProjectsController::class, 'create'])->name('projects.create');
        Route::post('projects', [\App\Http\Controllers\ProjectsController::class, 'store'])->name('projects.store');
        Route::get('projects/{project}/pdf', [\App\Http\Controllers\ProjectsController::class, 'pdf'])->name('projects.pdf');

        // Calendario de eventos (usar rutas comunes en grupo autenticado)
        Route::resource('events', \App\Http\Controllers\EventsController::class)->except(['index','show']);

        // Reportes (solo Directora)
        Route::get('reports/projects/phase', [\App\Http\Controllers\ReportsController::class, 'projectsByPhase'])
            ->name('reports.projects.phase');

        // Miembros del semillero (solo Directora)
        Route::post('groups/{group}/members', [\App\Http\Controllers\GroupMembersController::class, 'store'])->name('groups.members.store');
        Route::delete('groups/{group}/members/{member}', [\App\Http\Controllers\GroupMembersController::class, 'destroy'])->name('groups.members.destroy');

        // Administración de usuarios (solo Directora)
        Route::resource('users', \App\Http\Controllers\UsersAdminController::class)->parameters([
            'users' => 'user'
        ]);
    });

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', 'role:director_grupo'])
    ->group(function () {
        Route::get('/director-grupo', [\App\Http\Controllers\DirectorGrupoController::class, 'index'])->name('director_grupo.home');

        // Calendario de eventos (usar rutas comunes en grupo autenticado)

        // Módulo de semilleros asignados al Director de Grupo
        Route::get('mis-semilleros', [\App\Http\Controllers\DirectorGrupoGroupsController::class, 'index'])->name('director_grupo.groups.index');
        Route::get('mis-semilleros/{group}/integrantes', [\App\Http\Controllers\DirectorGrupoGroupsController::class, 'members'])->name('director_grupo.groups.members');
        Route::get('mis-semilleros/{group}/integrantes/crear', [\App\Http\Controllers\DirectorGrupoGroupsController::class, 'createMember'])->name('director_grupo.groups.members.create');
        Route::get('mis-semilleros/{group}/aprendices/buscar', [\App\Http\Controllers\DirectorGrupoGroupsController::class, 'searchApprentices'])->name('director_grupo.groups.apprentices.search');
        Route::post('mis-semilleros/{group}/integrantes', [\App\Http\Controllers\DirectorGrupoGroupsController::class, 'storeMember'])->name('director_grupo.groups.members.store');
        Route::get('mis-semilleros/{group}/integrantes/{member}/editar', [\App\Http\Controllers\DirectorGrupoGroupsController::class, 'editMember'])->name('director_grupo.groups.members.edit');
        Route::put('mis-semilleros/{group}/integrantes/{member}', [\App\Http\Controllers\DirectorGrupoGroupsController::class, 'updateMember'])->name('director_grupo.groups.members.update');
        Route::delete('mis-semilleros/{group}/integrantes/{member}', [\App\Http\Controllers\DirectorGrupoGroupsController::class, 'destroyMember'])->name('director_grupo.groups.members.destroy');

        // Proyectos del Director de Grupo
        Route::get('mis-proyectos', [\App\Http\Controllers\DirectorGrupoProjectsController::class, 'index'])->name('director_grupo.projects.index');
        Route::get('mis-proyectos/crear', [\App\Http\Controllers\DirectorGrupoProjectsController::class, 'create'])->name('director_grupo.projects.create');
        Route::post('mis-proyectos', [\App\Http\Controllers\DirectorGrupoProjectsController::class, 'store'])->name('director_grupo.projects.store');
        Route::get('mis-proyectos/{project}', [\App\Http\Controllers\DirectorGrupoProjectsController::class, 'show'])->name('director_grupo.projects.show');
        Route::get('mis-proyectos/{project}/editar', [\App\Http\Controllers\DirectorGrupoProjectsController::class, 'edit'])->name('director_grupo.projects.edit');
        Route::put('mis-proyectos/{project}', [\App\Http\Controllers\DirectorGrupoProjectsController::class, 'update'])->name('director_grupo.projects.update');
        Route::post('mis-proyectos/fases/{phase}/agregar-aprendiz', [\App\Http\Controllers\DirectorGrupoProjectsController::class, 'addPhaseMember'])->name('director_grupo.project_phases.members.store');
    });

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', 'role:aprendiz'])
    ->group(function () {
        Route::get('/aprendiz', [\App\Http\Controllers\ApprenticeController::class, 'index'])->name('aprendiz.home');
    });

