<?php

namespace App\Services;

use App\Models\ProgramModel;
use App\Models\RoleModel;
use Illuminate\Database\Eloquent\Collection;

class ProgramRoleService
{
    /**
     * Asigna un rol a un programa.
     *
     * @param int $programId
     * @param string|RoleModel $role
     * @return ProgramModel|null
     */
    public function assignRoleToProgram(int $programId, string|RoleModel $role): ?ProgramModel
    {
        $program = ProgramModel::find($programId);
        
        if (!$program) {
            return null;
        }

        if ($role instanceof RoleModel) {
            $program->roles()->syncWithoutDetaching([$role->id]);
        } else {
            $roleModel = RoleModel::where('slug', $role)->first();
            if ($roleModel) {
                $program->roles()->syncWithoutDetaching([$roleModel->id]);
            }
        }

        return $program->load('roles');
    }

    /**
     * Remueve un rol de un programa.
     *
     * @param int $programId
     * @param string|RoleModel $role
     * @return ProgramModel|null
     */
    public function removeRoleFromProgram(int $programId, string|RoleModel $role): ?ProgramModel
    {
        $program = ProgramModel::find($programId);
        
        if (!$program) {
            return null;
        }

        if ($role instanceof RoleModel) {
            $program->roles()->detach($role->id);
        } else {
            $roleModel = RoleModel::where('slug', $role)->first();
            if ($roleModel) {
                $program->roles()->detach($roleModel->id);
            }
        }

        return $program->load('roles');
    }

    /**
     * Sincroniza los roles de un programa.
     *
     * @param int $programId
     * @param array $roles
     * @return ProgramModel|null
     */
    public function syncProgramRoles(int $programId, array $roles): ?ProgramModel
    {
        $program = ProgramModel::find($programId);
        
        if (!$program) {
            return null;
        }

        $roleIds = collect($roles)->map(function ($role) {
            if ($role instanceof RoleModel) {
                return $role->id;
            }
            return RoleModel::where('slug', $role)->first()?->id;
        })->filter()->toArray();

        $program->roles()->sync($roleIds);

        return $program->load('roles');
    }

    /**
     * Obtiene los roles de un programa.
     *
     * @param int $programId
     * @return Collection
     */
    public function getProgramRoles(int $programId): Collection
    {
        $program = ProgramModel::with('roles')->find($programId);
        
        return $program ? $program->roles : collect();
    }
}
