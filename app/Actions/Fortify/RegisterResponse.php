<?php

namespace App\Actions\Fortify;

use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    public function toResponse($request): RedirectResponse
    {
        $user = $request->user();

        if (!$user) {
            // Fallback to Fortify home if somehow not authenticated after registration
            return redirect()->intended(config('fortify.home'));
        }

        return match ($user->role) {
            'directora' => redirect()->intended('/directora'),
            'director_grupo' => redirect()->intended('/director-grupo'),
            'aprendiz' => redirect()->intended('/aprendiz'),
            default => redirect()->intended(config('fortify.home')),
        };
    }
}
