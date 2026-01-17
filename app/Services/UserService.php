<?php

namespace App\Services;

use App\Models\RoleModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Obtiene todos los usuarios con paginación.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllUsers(int $perPage = 15): LengthAwarePaginator
    {
        return User::with('roles')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Obtiene un usuario por ID.
     *
     * @param int $id
     * @return User|null
     */
    public function getUserById(int $id): ?User
    {
        return User::with('roles')->find($id);
    }

    /**
     * Crea un nuevo usuario.
     *
     * @param array $data
     * @return User
     */
    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);
        
        $user = User::create($data);

        // Asignar roles si se proporcionan
        if (isset($data['roles']) && is_array($data['roles'])) {
            $user->syncRoles($data['roles']);
        }

        return $user->load('roles');
    }

    /**
     * Actualiza un usuario existente.
     *
     * @param int $id
     * @param array $data
     * @return User|null
     */
    public function updateUser(int $id, array $data): ?User
    {
        $user = User::find($id);
        
        if (!$user) {
            return null;
        }

        // Si se proporciona una nueva contraseña, hashearla
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        // Sincronizar roles si se proporcionan
        if (isset($data['roles']) && is_array($data['roles'])) {
            $user->syncRoles($data['roles']);
        }

        return $user->load('roles');
    }

    /**
     * Elimina un usuario.
     *
     * @param int $id
     * @return bool
     */
    public function deleteUser(int $id): bool
    {
        $user = User::find($id);
        
        if (!$user) {
            return false;
        }

        return $user->delete();
    }

    /**
     * Asigna un rol a un usuario.
     *
     * @param int $userId
     * @param string|RoleModel $role
     * @return User|null
     */
    public function assignRoleToUser(int $userId, string|RoleModel $role): ?User
    {
        $user = User::find($userId);
        
        if (!$user) {
            return null;
        }

        $user->assignRole($role);

        return $user->load('roles');
    }

    /**
     * Remueve un rol de un usuario.
     *
     * @param int $userId
     * @param string|RoleModel $role
     * @return User|null
     */
    public function removeRoleFromUser(int $userId, string|RoleModel $role): ?User
    {
        $user = User::find($userId);
        
        if (!$user) {
            return null;
        }

        $user->removeRole($role);

        return $user->load('roles');
    }

    /**
     * Sincroniza los roles de un usuario.
     *
     * @param int $userId
     * @param array $roles
     * @return User|null
     */
    public function syncUserRoles(int $userId, array $roles): ?User
    {
        $user = User::find($userId);
        
        if (!$user) {
            return null;
        }

        $user->syncRoles($roles);

        return $user->load('roles');
    }

    /**
     * Busca usuarios por término de búsqueda.
     *
     * @param string $search
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function searchUsers(string $search, int $perPage = 15): LengthAwarePaginator
    {
        return User::with('roles')
            ->where('name', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->latest()
            ->paginate($perPage);
    }
}
