<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\LoginService;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    public function __construct(
        private LoginService $loginService
    ) {}

    /**
     * Autentica un usuario.
     *
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $credentials = $request->only(['email', 'password']);

            $result = $this->loginService->attemptLogin($credentials);

            if (!$result) {
                return response()->json([
                    'status' => 401,
                    'message' => 'Error de autenticación',
                    'errors' => 'Credenciales inválidas',
                ], 401);
            }

            return response()->json([
                'status' => 200,
                'message' => 'Autenticación exitosa',
                'data' => $result,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en login: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 500,
                'message' => 'Error al iniciar sesión',
                'errors' => 'Ocurrió un error inesperado. Por favor, intenta nuevamente.',
            ], 500);
        }
    }

    /**
     * Cierra la sesión del usuario actual.
     *
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        $this->loginService->logout();

        return response()->json([
            'status' => 200,
            'message' => 'Cierre de sesión exitoso',
        ]);
    }

    /**
     * Obtiene el usuario autenticado actual.
     *
     * @return JsonResponse
     */
    public function me(): JsonResponse
    {
        try {
            $user = $this->loginService->getAuthenticatedUser();

            if (!$user) {
                return response()->json([
                    'status' => 401,
                    'message' => 'Error de autenticación',
                    'errors' => 'Usuario no autenticado',
                ], 401);
            }

            // Obtener los programas del usuario
            $programs = $this->loginService->getUserPrograms();

            return response()->json([
                'status' => 200,
                'message' => 'Usuario autenticado',
                'data' => [
                    'user' => $user,
                    'programs' => $programs,
                ],
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en me: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 500,
                'message' => 'Error al obtener información del usuario',
                'errors' => 'Ocurrió un error inesperado. Por favor, intenta nuevamente.',
            ], 500);
        }
    }

    /**
     * Obtiene los programas del usuario autenticado.
     *
     * @return JsonResponse
     */
    public function programs(): JsonResponse
    {
        try {
            $programs = $this->loginService->getUserPrograms();

            return response()->json([
                'status' => 200,
                'message' => 'Programas del usuario',
                'data' => $programs,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error en programs: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 500,
                'message' => 'Error al obtener programas',
                'errors' => 'Ocurrió un error inesperado. Por favor, intenta nuevamente.',
            ], 500);
        }
    }

    /**
     * Verifica si el usuario está autenticado.
     *
     * @return JsonResponse
     */
    public function check(): JsonResponse
    {
        $isAuthenticated = $this->loginService->isAuthenticated();

        return response()->json([
            'status' => 200,
            'message' => 'Verificación de autenticación',
            'data' => [
                'authenticated' => $isAuthenticated,
            ],
        ]);
    }
}
