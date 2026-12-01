<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehiculosRequest;
use App\Services\VehiculosService;
use App\Http\Controllers\Concerns\AuthorizesWithPermissions;
use Illuminate\Routing\Controllers\HasMiddleware;

///holas
class VehiculosController extends Controller implements HasMiddleware
{
    use AuthorizesWithPermissions;

    public static function permissions(): array
    {
        return [
            'index' => 'vehiculos.view',
            'show' => 'vehiculos.view',
            'findByMarca' => 'vehiculos.view',
            'findByModelo' => 'vehiculos.view',
            'findByPlaca' => 'vehiculos.view',
            'findByUsuario' => 'vehiculos.view',

            'store' => 'vehiculos.create',
            'update' => 'vehiculos.update',
            'destroy' => 'vehiculos.delete',
        ];
    }

    public function __construct(private VehiculosService $vehiculosService)
    {
    }

    // Traer todos los registros
    public function index()
    {
        $registros = $this->vehiculosService->getAll();

        return response()->json([
            'message' => 'Se listaron los vehículos correctamente',
            'data' => $registros
        ], 200);
    }

    // Crear un registro
    public function store(VehiculosRequest $request)
    {
        $registroVehiculo = $this->vehiculosService->create($request->validated());

        return response()->json([
            'message' => 'El vehículo se creó correctamente',
            'datosRegistrados' => $registroVehiculo
        ], 201);
    }

    // Traer un registro por id
    public function show(string $id)
    {
        $registro = $this->vehiculosService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró el vehículo con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'Se listó el vehículo correctamente',
            'data' => $registro
        ], 200);
    }

    // Actualizar un registro
    public function update(VehiculosRequest $request, string $id)
    {
        $registroActualizado = $this->vehiculosService->update($id, $request->validated());

        if (!$registroActualizado) {
            return response()->json([
                'message' => 'No se encontró el vehículo con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'El vehículo se actualizó correctamente',
            'data' => $registroActualizado
        ], 200);
    }

    // Eliminar un registro
    public function destroy(string $id)
    {
        $eliminado = $this->vehiculosService->delete($id);

        if (!$eliminado) {
            return response()->json([
                'message' => 'No se encontró el vehículo con ese id'
            ], 404);
        }

        return response()->json([
            'message' => 'El vehículo se eliminó correctamente',
        ], 200);
    }

    // Buscar vehículos por marca
    public function findByMarca(string $marca)
    {
        $registros = $this->vehiculosService->findByMarca($marca);

        return response()->json([
            'message' => 'Vehículos filtrados por marca',
            'data' => $registros
        ], 200);
    }

    // Buscar vehículos por usuario
    public function findByUsuario(string $usuarioId)
    {
        $registros = $this->vehiculosService->findByUsuario((int) $usuarioId);

        return response()->json([
            'message' => 'Vehículos filtrados por usuario',
            'data' => $registros
        ], 200);
    }

    // Buscar vehículo por placa
    public function findByPlaca(string $placa)
    {
        $registro = $this->vehiculosService->findByPlaca($placa);

        if (!$registro) {
            return response()->json([
                'message' => 'No se encontró ningún vehículo con esa placa'
            ], 404);
        }

        return response()->json([
            'message' => 'Vehículo encontrado por placa',
            'data' => $registro
        ], 200);
    }

    // Buscar vehículos por modelo
    public function findByModelo(string $modelo)
    {
        $registros = $this->vehiculosService->findByModelo($modelo);

        return response()->json([
            'message' => 'Vehículos filtrados por modelo',
            'data' => $registros
        ], 200);
    }
}