<?php

namespace App\Services;

use App\Models\ProgramModel;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProgramService
{
    /**
     * Obtiene todos los programas con paginación.
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function getAllPrograms(int $perPage = 15): LengthAwarePaginator
    {
        return ProgramModel::with('roles')
            ->orderBy('order')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Obtiene todos los programas activos sin paginación.
     *
     * @return Collection
     */
    public function getAllProgramsList(): Collection
    {
        return ProgramModel::where('is_active', true)
            ->with('roles')
            ->orderBy('order')
            ->get();
    }

    /**
     * Obtiene un programa por ID.
     *
     * @param int $id
     * @return ProgramModel|null
     */
    public function getProgramById(int $id): ?ProgramModel
    {
        return ProgramModel::with('roles')->find($id);
    }

    /**
     * Obtiene un programa por slug.
     *
     * @param string $slug
     * @return ProgramModel|null
     */
    public function getProgramBySlug(string $slug): ?ProgramModel
    {
        return ProgramModel::with('roles')->where('slug', $slug)->first();
    }

    /**
     * Crea un nuevo programa.
     *
     * @param array $data
     * @return ProgramModel
     */
    public function createProgram(array $data): ProgramModel
    {
        // Generar slug automáticamente desde el name
        $data['slug'] = \Illuminate\Support\Str::slug($data['name']);

        $program = ProgramModel::create($data);

        // Asignar roles si se proporcionan
        if (isset($data['roles']) && is_array($data['roles'])) {
            $program->roles()->sync($data['roles']);
        }

        return $program->load('roles');
    }

    /**
     * Actualiza un programa existente.
     *
     * @param int $id
     * @param array $data
     * @return ProgramModel|null
     */
    public function updateProgram(int $id, array $data): ?ProgramModel
    {
        $program = ProgramModel::find($id);
        
        if (!$program) {
            return null;
        }

        // Verificar si es estático y no permitir edición
        if ($program->is_static && isset($data['is_static']) && !$data['is_static']) {
            // No permitir cambiar is_static de true a false
            unset($data['is_static']);
        }

        // Si se actualiza el name, regenerar slug automáticamente
        if (isset($data['name'])) {
            $data['slug'] = \Illuminate\Support\Str::slug($data['name']);
        }

        $program->update($data);

        // Sincronizar roles si se proporcionan
        if (isset($data['roles']) && is_array($data['roles'])) {
            $program->roles()->sync($data['roles']);
        }

        return $program->load('roles');
    }

    /**
     * Elimina un programa.
     *
     * @param int $id
     * @return bool
     */
    public function deleteProgram(int $id): bool
    {
        $program = ProgramModel::find($id);
        
        if (!$program) {
            return false;
        }

        // No permitir eliminar programas estáticos
        if ($program->is_static) {
            return false;
        }

        return $program->delete();
    }

    /**
     * Activa un programa.
     *
     * @param int $id
     * @return ProgramModel|null
     */
    public function activateProgram(int $id): ?ProgramModel
    {
        $program = ProgramModel::find($id);
        
        if (!$program) {
            return null;
        }

        $program->update(['is_active' => true]);

        return $program;
    }

    /**
     * Desactiva un programa.
     *
     * @param int $id
     * @return ProgramModel|null
     */
    public function deactivateProgram(int $id): ?ProgramModel
    {
        $program = ProgramModel::find($id);
        
        if (!$program) {
            return null;
        }

        $program->update(['is_active' => false]);

        return $program;
    }

    /**
     * Obtiene los programas por rol.
     *
     * @param int $roleId
     * @return Collection
     */
    public function getProgramsByRole(int $roleId): Collection
    {
        return ProgramModel::whereHas('roles', function ($query) use ($roleId) {
            $query->where('roles.id', $roleId);
        })
        ->where('is_active', true)
        ->orderBy('order')
        ->get();
    }
}
