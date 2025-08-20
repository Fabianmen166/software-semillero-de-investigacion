<?php

namespace App\Actions\Fortify;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();

        return match ($user->role) {
            'directora' => redirect()->intended('/directora'),
            'director_grupo' => redirect()->intended('/director-grupo'),
            'aprendiz' => redirect()->intended('/aprendiz'),
            default => redirect()->intended(config('fortify.home')),
        };
    }
}
