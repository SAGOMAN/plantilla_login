<?php

namespace App\Services;

use App\Models\RoleModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class RoleService
{
    /**
     * Obtiene todos los roles con paginación.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllRoles(int $perPage = 15): LengthAwarePaginator
    {
        return RoleModel::with('users')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Obtiene todos los roles sin paginación.
     *
     * @return Collection
     */
    public function getAllRolesList(): Collection
    {
        return RoleModel::where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * Obtiene un rol por ID.
     *
     * @param int $id
     * @return RoleModel|null
     */
    public function getRoleById(int $id): ?RoleModel
    {
        return RoleModel::with('users')->find($id);
    }

    /**
     * Obtiene un rol por slug.
     *
     * @param string $slug
     * @return RoleModel|null
     */
    public function getRoleBySlug(string $slug): ?RoleModel
    {
        return RoleModel::with('users')->where('slug', $slug)->first();
    }

    /**
     * Crea un nuevo rol.
     *
     * @param array $data
     * @return RoleModel
     */
    public function createRole(array $data): RoleModel
    {
        // Generar slug automáticamente desde el name
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);

        return RoleModel::create($data);
    }

    /**
     * Actualiza un rol existente.
     *
     * @param int $id
     * @param array $data
     * @return RoleModel|null
     */
    public function updateRole(int $id, array $data): ?RoleModel
    {
        $role = RoleModel::find($id);
        
        if (!$role) {
            return null;
        }

        // Si se actualiza el name, regenerar slug automáticamente
        if (isset($data['name'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        }

        $role->update($data);

        return $role->load('users');
    }

    /**
     * Elimina un rol.
     *
     * @param int $id
     * @return bool
     */
    public function deleteRole(int $id): bool
    {
        $role = RoleModel::find($id);
        
        if (!$role) {
            return false;
        }

        return $role->delete();
    }

    /**
     * Activa un rol.
     *
     * @param int $id
     * @return RoleModel|null
     */
    public function activateRole(int $id): ?RoleModel
    {
        $role = RoleModel::find($id);
        
        if (!$role) {
            return null;
        }

        $role->update(['is_active' => true]);

        return $role;
    }

    /**
     * Desactiva un rol.
     *
     * @param int $id
     * @return RoleModel|null
     */
    public function deactivateRole(int $id): ?RoleModel
    {
        $role = RoleModel::find($id);
        
        if (!$role) {
            return null;
        }

        $role->update(['is_active' => false]);

        return $role;
    }

    /**
     * Obtiene los usuarios de un rol específico.
     *
     * @param int $roleId
     * @return Collection
     */
    public function getRoleUsers(int $roleId): Collection
    {
        $role = RoleModel::with('users')->find($roleId);
        
        return $role ? $role->users : collect();
    }
}
