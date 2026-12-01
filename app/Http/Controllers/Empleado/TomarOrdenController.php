<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrdenCajaRequest;
use App\Models\MenuDia;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use App\Services\OrdenCajaService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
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
        try {
            return $this->registrar($request, $servicio);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // TEMPORAL (diagnóstico): muestra el error real en pantalla y lo deja en el log.
            report($e);

            return back()->withInput()->with('error', 'No se pudo registrar el ticket: '.class_basename($e).' — '.mb_substr($e->getMessage(), 0, 400));
        }
    }

    private function registrar(StoreOrdenCajaRequest $request, OrdenCajaService $servicio): RedirectResponse
    {
        $this->asegurarColumnaCodigoCliente();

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

    /**
     * La columna se añadió en una migración reciente; si producción aún no la tiene, se crea aquí
     * (en Vercel las migraciones no se ejecutan solas).
     */
    private function asegurarColumnaCodigoCliente(): void
    {
        if (Schema::hasColumn('pedidos', 'cliente_codigo')) {
            return;
        }

        Schema::table('pedidos', function (Blueprint $table): void {
            $table->string('cliente_codigo', 30)->nullable()->after('cliente_nombre_caja');
        });
    }
}
