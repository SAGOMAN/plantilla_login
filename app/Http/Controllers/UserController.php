<?php

namespace App\Http\Controllers;

use App\Http\Requests\User\AssignRoleRequest;
use App\Http\Requests\User\RemoveRoleRequest;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\SyncRolesRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    /**
     * Lista todos los usuarios.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 15);
        $search = $request->get('search');

        if ($search) {
            $users = $this->userService->searchUsers($search, $perPage);
        } else {
            $users = $this->userService->getAllUsers($perPage);
        }

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    /**
     * Muestra un usuario específico.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    /**
     * Crea un nuevo usuario.
     *
     * @param StoreUserRequest $request
     * @return JsonResponse
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->userService->createUser($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Usuario creado exitosamente',
            'data' => $user,
        ], 201);
    }

    /**
     * Actualiza un usuario existente.
     *
     * @param UpdateUserRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        $user = $this->userService->updateUser($id, $request->validated());

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Usuario actualizado exitosamente',
            'data' => $user,
        ]);
    }

    /**
     * Elimina un usuario.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->userService->deleteUser($id);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Usuario eliminado exitosamente',
        ]);
    }

    /**
     * Asigna un rol a un usuario.
     *
     * @param AssignRoleRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function assignRole(AssignRoleRequest $request, int $id): JsonResponse
    {
        $user = $this->userService->assignRoleToUser($id, $request->validated()['role']);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rol asignado exitosamente',
            'data' => $user,
        ]);
    }

    /**
     * Remueve un rol de un usuario.
     *
     * @param RemoveRoleRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function removeRole(RemoveRoleRequest $request, int $id): JsonResponse
    {
        $user = $this->userService->removeRoleFromUser($id, $request->validated()['role']);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Rol removido exitosamente',
            'data' => $user,
        ]);
    }

    /**
     * Sincroniza los roles de un usuario.
     *
     * @param SyncRolesRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function syncRoles(SyncRolesRequest $request, int $id): JsonResponse
    {
        $user = $this->userService->syncUserRoles($id, $request->validated()['roles']);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario no encontrado',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Roles sincronizados exitosamente',
            'data' => $user,
        ]);
    }
}
