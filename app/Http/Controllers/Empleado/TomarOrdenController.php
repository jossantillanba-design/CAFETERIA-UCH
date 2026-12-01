<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrdenCajaRequest;
use App\Models\MenuDia;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use App\Services\OrdenCajaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TomarOrdenController extends Controller
{
    public function create(): View
    {
        // Mismo criterio que el catálogo del cliente: todo menú activo es vendible.
        $menus = MenuDia::query()
            ->activos()
            ->with('opciones.componente')
            ->orderBy('tipo_menu')
            ->get();

        $productos = Producto::query()
            ->activos()
            ->where('stock_actual', '>', 0)
            ->with('categoria')
            ->orderBy('nombre')
            ->get();

        return view('empleado.tomar-orden', [
            'menus' => $menus,
            'productos' => $productos,
        ]);
    }

    public function store(StoreOrdenCajaRequest $request, OrdenCajaService $servicio): RedirectResponse
    {
        $datos = $request->validated();

        if (! empty($datos['cliente_id'])) {
            $cliente = User::query()
                ->where('rol', 'cliente')
                ->findOrFail($datos['cliente_id']);

            $datos['cliente_nombre_caja'] = $cliente->name;
            $datos['cliente_codigo'] = $cliente->codigo_estudiante ?: $datos['cliente_codigo'];
        }

        $datos['monto_recibido'] = $datos['metodo_pago'] === Pedido::METODO_EFECTIVO
            ? $datos['monto_recibido']
            : null;

        $pedido = $servicio->crearPedido($datos, $datos['productos']);

        return redirect()
            ->route('empleado.pedidos.ticket', ['pedido' => $pedido, 'imprimir' => 1])
            ->with('mensaje', 'Ticket #'.$pedido->id.' registrado por S/ '.number_format((float) $pedido->total, 2).'.');
    }
}
