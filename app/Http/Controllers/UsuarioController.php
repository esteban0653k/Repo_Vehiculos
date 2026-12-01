<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesWithPermissions;
use App\Http\Requests\UsuarioRequest;
use App\Models\Role;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UsuarioController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions {
        middleware as permissionMiddleware;
    }

    public function __construct(private UsuarioService $usuarioService) {}

    public static function middleware(): array
    {
        return array_map(function (Middleware $middleware) {
            return $middleware->except(['store']);
        }, self::permissionMiddleware());
    }

    public static function permissions(): array
    {
        return [
            'index' => 'usuarios.view',
            'show' => 'usuarios.view',
            'findByName' => 'usuarios.view',

            'update' => 'usuarios.update',
            'destroy' => 'usuarios.delete',
        ];
    }

    public function index(): JsonResponse
    {
        $registros = $this->usuarioService->getAll();

        return response()->json([
            'message' => 'Se listaron los usuarios correctamente',
            'data' => $registros,
        ], 200);
    }

    public function store(UsuarioRequest $request): JsonResponse
    {
        $datos = $request->validated();

        // Si no se envía role_id, asigna Administrador por defecto para que el token tenga acceso completo
        if (empty($datos['role_id'])) {
            $adminRole = Role::where('name', 'Administrador')->first();
            $datos['role_id'] = $adminRole?->id ?? 1;
        }

        $registroUsuario = $this->usuarioService->create($datos);
        $registroUsuario->load('role');

        // Genera el token JWT para el usuario recién creado
        $token = auth('api')->login($registroUsuario);

        return response()->json([
            'message' => 'El usuario se creó correctamente',
            'data' => $registroUsuario,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $registro = $this->usuarioService->getById($id);

        if (! $registro) {
            return response()->json([
                'message' => 'No se encontró el usuario con ese ID',
            ], 404);
        }

        return response()->json([
            'message' => 'Se obtuvo el usuario correctamente',
            'data' => $registro,
        ], 200);
    }

    public function update(UsuarioRequest $request, string $id): JsonResponse
    {
        $registroActualizado = $this->usuarioService->update($id, $request->validated());

        if (! $registroActualizado) {
            return response()->json([
                'message' => 'No se encontró el usuario con ese ID',
            ], 404);
        }

        return response()->json([
            'message' => 'Se actualizó el usuario correctamente',
            'data' => $registroActualizado,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $eliminado = $this->usuarioService->delete($id);

        if (! $eliminado) {
            return response()->json([
                'message' => 'No se encontró el usuario con ese ID',
            ], 404);
        }

        return response()->json([
            'message' => 'El usuario se eliminó correctamente',
        ], 200);
    }

    public function findByName(string $name): JsonResponse
    {
        $registros = $this->usuarioService->findByName($name);

        return response()->json([
            'message' => 'Usuarios filtrados por nombre',
            'data' => $registros,
        ], 200);
    }
}
