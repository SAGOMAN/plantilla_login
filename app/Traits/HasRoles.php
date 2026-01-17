<?php

namespace App\Traits;

use App\Models\RoleModel;

trait HasRoles
{
    /**
     * Verifica si el usuario tiene un rol específico.
     *
     * @param string|RoleModel $role
     * @return bool
     */
    public function hasRole(string|RoleModel $role): bool
    {
        if ($role instanceof RoleModel) {
            return $this->roles()->where('id', $role->id)->exists();
        }

        return $this->roles()->where('slug', $role)->exists();
    }

    /**
     * Verifica si el usuario tiene alguno de los roles especificados.
     *
     * @param array $roles
     * @return bool
     */
    public function hasAnyRole(array $roles): bool
    {
        return $this->roles()->whereIn('slug', $roles)->exists();
    }

    /**
     * Verifica si el usuario tiene todos los roles especificados.
     *
     * @param array $roles
     * @return bool
     */
    public function hasAllRoles(array $roles): bool
    {
        $userRoles = $this->roles()->pluck('slug')->toArray();
        
        return count(array_intersect($roles, $userRoles)) === count($roles);
    }

    /**
     * Asigna un rol al usuario.
     *
     * @param string|RoleModel|array $role
     * @return void
     */
    public function assignRole(string|RoleModel|array $role): void
    {
        if (is_array($role)) {
            $roleIds = collect($role)->map(function ($r) {
                if ($r instanceof RoleModel) {
                    return $r->id;
                }
                return RoleModel::where('slug', $r)->first()?->id;
            })->filter()->toArray();
            
            $this->roles()->syncWithoutDetaching($roleIds);
            return;
        }

        if ($role instanceof RoleModel) {
            $this->roles()->syncWithoutDetaching([$role->id]);
            return;
        }

        $roleModel = RoleModel::where('slug', $role)->first();
        if ($roleModel) {
            $this->roles()->syncWithoutDetaching([$roleModel->id]);
        }
    }

    /**
     * Remueve un rol del usuario.
     *
     * @param string|RoleModel $role
     * @return void
     */
    public function removeRole(string|RoleModel $role): void
    {
        if ($role instanceof RoleModel) {
            $this->roles()->detach($role->id);
            return;
        }

        $roleModel = RoleModel::where('slug', $role)->first();
        if ($roleModel) {
            $this->roles()->detach($roleModel->id);
        }
    }

    /**
     * Sincroniza los roles del usuario (reemplaza todos los roles actuales).
     *
     * @param array $roles
     * @return void
     */
    public function syncRoles(array $roles): void
    {
        $roleIds = collect($roles)->map(function ($role) {
            if ($role instanceof RoleModel) {
                return $role->id;
            }
            return RoleModel::where('slug', $role)->first()?->id;
        })->filter()->toArray();

        $this->roles()->sync($roleIds);
    }

    /**
     * Remueve todos los roles del usuario.
     *
     * @return void
     */
    public function removeAllRoles(): void
    {
        $this->roles()->detach();
    }
}
