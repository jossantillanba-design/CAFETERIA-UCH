<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function buscar(Request $request): JsonResponse
    {
        $buscar = trim((string) $request->query('q', ''));

        $clientes = User::query()
            ->where('rol', 'cliente')
            ->when($buscar !== '', function (Builder $query) use ($buscar): void {
                $query->where(function (Builder $query) use ($buscar): void {
                    $query->where('name', 'like', '%'.$buscar.'%')
                        ->orWhere('email', 'like', '%'.$buscar.'%')
                        ->orWhere('codigo_estudiante', 'like', '%'.$buscar.'%');
                });
            })
            ->orderBy('name')
            ->limit(8)
            ->get(['id', 'name', 'email', 'codigo_estudiante']);

        return response()->json($clientes);
    }
}
