<?php

namespace App\Http\Controllers;

use App\Http\Requests\UsuarioRequest;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;

class UsuarioController extends Controller
{
    public function __construct(private UsuarioService $usuarioService) {}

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
        $registroUsuario = $this->usuarioService->create($request->validated());

        return response()->json([
            'message' => 'El usuario se creó correctamente',
            'data' => $registroUsuario,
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
