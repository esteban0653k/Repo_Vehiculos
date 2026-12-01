<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\AuthorizesWithPermissions;
use App\Http\Requests\RoleRequest;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;

class RoleController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public function __construct(private RoleService $roleService) {}

    public static function permissions(): array
    {
       return [
           'index' => 'roles.view',
           'show' => 'roles.view',
           'findByNombre' => 'roles.view',

           'store' => 'roles.create',
           'update' => 'roles.update',
           'destroy' => 'roles.delete',
        ];
    }

    public function index(): JsonResponse
    {
        $roles = $this->roleService->getAll();

        return response()->json([
            'message' => 'Se listaron los roles correctamente',
            'data' => $roles,
        ], 200);
    }

    public function store(RoleRequest $request): JsonResponse
    {
        $role = $this->roleService->create($request->validated());

        return response()->json([
            'message' => 'El rol se creó correctamente',
            'data' => $role,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $role = $this->roleService->getById($id);

        if (! $role) {
            return response()->json([
                'message' => 'No se encontró el rol con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'Se obtuvo el rol correctamente',
            'data' => $role,
        ], 200);
    }

    public function update(RoleRequest $request, string $id): JsonResponse
    {
        $role = $this->roleService->update($id, $request->validated());

        if (! $role) {
            return response()->json([
                'message' => 'No se encontró el rol con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'El rol se actualizó correctamente',
            'data' => $role,
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $deleted = $this->roleService->delete($id);

        if (! $deleted) {
            return response()->json([
                'message' => 'No se encontró el rol con ese id',
            ], 404);
        }

        return response()->json([
            'message' => 'El rol se eliminó correctamente',
        ], 200);
    }

    public function findByNombre(string $nombre): JsonResponse
    {
        $roles = $this->roleService->findByNombre($nombre);

        return response()->json([
            'message' => 'Roles filtrados por nombre',
            'data' => $roles,
        ], 200);
    }
}
