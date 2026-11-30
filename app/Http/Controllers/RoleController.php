<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Services\RoleService;
use Illuminate\Http\JsonResponse;

class RoleController extends Controller
{
    public function __construct(private RoleService $roleService) {}

    /**
     * List all roles.
     */
    public function index(): JsonResponse
    {
        $roles = $this->roleService->getAll();

        return response()->json([
            'message' => 'Se listaron los roles correctamente',
            'data' => $roles,
        ], 200);
    }

    /**
     * Store a newly created role.
     */
    public function store(RoleRequest $request): JsonResponse
    {
        $role = $this->roleService->create($request->validated());

        return response()->json([
            'message' => 'El rol se creó correctamente',
            'data' => $role,
        ], 201);
    }

    /**
     * Display the specified role.
     */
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

    /**
     * Update the specified role.
     */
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

    /**
     * Remove the specified role.
     */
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

    /**
     * Search roles by name.
     */
    public function findByNombre(string $nombre): JsonResponse
    {
        $roles = $this->roleService->findByNombre($nombre);

        return response()->json([
            'message' => 'Roles filtrados por nombre',
            'data' => $roles,
        ], 200);
    }
}
