<?php

namespace App\Http\Controllers;

use App\Http\Requests\Program\AssignRoleRequest;
use App\Http\Requests\Program\RemoveRoleRequest;
use App\Http\Requests\Program\StoreProgramRequest;
use App\Http\Requests\Program\SyncRolesRequest;
use App\Http\Requests\Program\UpdateProgramRequest;
use App\Services\ProgramRoleService;
use App\Services\ProgramService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function __construct(
        private ProgramService $programService,
        private ProgramRoleService $programRoleService
    ) {}

    /**
     * Lista todos los programas.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $programs = $this->programService->getAllPrograms($perPage);

        return response()->json([
            'success' => true,
            'data' => $programs,
        ]);
    }

    /**
     * Lista todos los programas activos (sin paginación).
     *
     * @return JsonResponse
     */
    public function list(): JsonResponse
    {
        $programs = $this->programService->getAllProgramsList();

        return response()->json([
            'success' => true,
            'data' => $programs,
        ]);
    }

    /**
     * Muestra un programa específico.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $program = $this->programService->getProgramById($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Programa no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $program,
        ]);
    }

    /**
     * Crea un nuevo programa.
     *
     * @param StoreProgramRequest $request
     * @return JsonResponse
     */
    public function store(StoreProgramRequest $request): JsonResponse
    {
        $program = $this->programService->createProgram($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Programa creado exitosamente',
            'data' => $program,
        ], 201);
    }

    /**
     * Actualiza un programa existente.
     *
     * @param UpdateProgramRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateProgramRequest $request, int $id): JsonResponse
    {
        $program = $this->programService->getProgramById($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Programa no encontrado',
            ], 404);
        }

        // Verificar si es estático y no permitir edición de ciertos campos
        if ($program->is_static) {
            $validated = $request->validated();
            // No permitir cambiar campos críticos en programas estáticos
            unset($validated['name'], $validated['slug'], $validated['is_static']);
            $program = $this->programService->updateProgram($id, $validated);
        } else {
            $program = $this->programService->updateProgram($id, $request->validated());
        }

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el programa',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Programa actualizado exitosamente',
            'data' => $program,
        ]);
    }

    /**
     * Elimina un programa.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $program = $this->programService->getProgramById($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Programa no encontrado',
            ], 404);
        }

        if ($program->is_static) {
            return response()->json([
                'success' => false,
                'message' => 'No se puede eliminar un programa estático',
            ], 403);
        }

        $deleted = $this->programService->deleteProgram($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el programa',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Programa eliminado exitosamente',
        ]);
    }

    /**
     * Activa un programa.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function activate(int $id): JsonResponse
    {
        $program = $this->programService->activateProgram($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Programa no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Programa activado exitosamente',
            'data' => $program,
        ]);
    }

    /**
     * Desactiva un programa.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function deactivate(int $id): JsonResponse
    {
        $program = $this->programService->deactivateProgram($id);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Programa no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Programa desactivado exitosamente',
            'data' => $program,
        ]);
    }

    /**
     * Asigna un rol a un programa.
     *
     * @param AssignRoleRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function assignRole(AssignRoleRequest $request, int $id): JsonResponse
    {
        $program = $this->programRoleService->assignRoleToProgram($id, $request->validated()['role']);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Programa no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rol asignado exitosamente',
            'data' => $program,
        ]);
    }

    /**
     * Remueve un rol de un programa.
     *
     * @param RemoveRoleRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function removeRole(RemoveRoleRequest $request, int $id): JsonResponse
    {
        $program = $this->programRoleService->removeRoleFromProgram($id, $request->validated()['role']);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Programa no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rol removido exitosamente',
            'data' => $program,
        ]);
    }

    /**
     * Sincroniza los roles de un programa.
     *
     * @param SyncRolesRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function syncRoles(SyncRolesRequest $request, int $id): JsonResponse
    {
        $program = $this->programRoleService->syncProgramRoles($id, $request->validated()['roles']);

        if (!$program) {
            return response()->json([
                'success' => false,
                'message' => 'Programa no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Roles sincronizados exitosamente',
            'data' => $program,
        ]);
    }

    /**
     * Obtiene los roles de un programa.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function roles(int $id): JsonResponse
    {
        $roles = $this->programRoleService->getProgramRoles($id);

        return response()->json([
            'success' => true,
            'data' => $roles,
        ]);
    }

    /**
     * Obtiene los programas por rol.
     *
     * @param int $roleId
     * @return JsonResponse
     */
    public function byRole(int $roleId): JsonResponse
    {
        $programs = $this->programService->getProgramsByRole($roleId);

        return response()->json([
            'success' => true,
            'data' => $programs,
        ]);
    }
}
