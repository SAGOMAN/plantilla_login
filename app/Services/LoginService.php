<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginService
{
    /**
     * Intenta autenticar un usuario y genera un token de Sanctum.
     *
     * @param array $credentials
     * @return array|null
     */
    public function attemptLogin(array $credentials): ?array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return null;
        }

        // Cargar los roles del usuario
        $user->load('roles');

        // Obtener los programas del usuario
        $programs = $this->getUserProgramsForUser($user);

        // Crear token de Sanctum
        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
            'programs' => $programs,
        ];
    }

    /**
     * Revoca todos los tokens del usuario actual.
     *
     * @return bool
     */
    public function logout(): bool
    {
        $user = auth()->user();
        
        if ($user) {
            // Revocar todos los tokens del usuario
            $user->tokens()->delete();
        }

        return true;
    }

    /**
     * Obtiene el usuario autenticado actual.
     *
     * @return User|null
     */
    public function getAuthenticatedUser(): ?User
    {
        $user = auth()->user();
        
        if ($user) {
            $user->load('roles');
        }

        return $user;
    }

    /**
     * Obtiene los programas del usuario autenticado basado en sus roles.
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserPrograms(): \Illuminate\Database\Eloquent\Collection
    {
        $user = auth()->user();
        
        if (!$user) {
            return collect();
        }

        return $this->getUserProgramsForUser($user);
    }

    /**
     * Obtiene los programas de un usuario específico basado en sus roles.
     *
     * @param User $user
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getUserProgramsForUser(User $user): \Illuminate\Database\Eloquent\Collection
    {
        try {
            // Obtener los IDs de los roles del usuario (especificar tabla para evitar ambigüedad)
            $roleIds = $user->roles()->pluck('roles.id')->toArray();

            if (empty($roleIds)) {
                return collect();
            }

            // Obtener los programas que tienen alguno de los roles del usuario
            return \App\Models\ProgramModel::whereHas('roles', function ($query) use ($roleIds) {
                $query->whereIn('roles.id', $roleIds);
            })
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
        } catch (\Exception $e) {
            // En caso de error, retornar colección vacía
            \Log::error('Error al obtener programas del usuario: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Verifica si el usuario está autenticado.
     *
     * @return bool
     */
    public function isAuthenticated(): bool
    {
        return auth()->check();
    }
}
