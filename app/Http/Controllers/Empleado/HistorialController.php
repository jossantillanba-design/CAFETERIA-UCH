<?php

namespace App\Http\Controllers\Empleado;

use App\Http\Controllers\Controller;
use App\Models\DetallePedido;
use App\Models\Pedido;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistorialController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $origenFiltro = (string) $request->query('origen', 'todos');
        $metodoFiltro = (string) $request->query('metodo_pago', 'todos');

        if (! in_array($origenFiltro, ['todos', Pedido::ORIGEN_WEB, Pedido::ORIGEN_CAJA], true)) {
            $origenFiltro = 'todos';
        }

        if (! in_array($metodoFiltro, ['todos', Pedido::METODO_EFECTIVO, Pedido::METODO_YAPE_PLIN, Pedido::METODO_TARJETA], true)) {
            $metodoFiltro = 'todos';
        }

        $fechaHistorial = (string) $request->query('fecha', '');
        $fechaValida = preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaHistorial) === 1
            && checkdate((int) substr($fechaHistorial, 5, 2), (int) substr($fechaHistorial, 8, 2), (int) substr($fechaHistorial, 0, 4));

        if (! $fechaValida) {
            $fechaHistorial = today()->toDateString();
        }

        $relaciones = [
            'cliente',
            'detalles.producto',
            'detalles.menu',
            'detalles.entrada',
            'detalles.fondo',
            'detalles.refresco',
        ];

        $consultaBase = Pedido::query()
            ->whereIn('estado', ['entregado', 'cancelado'])
            ->whereDate('created_at', $fechaHistorial);
        $this->aplicarFiltros($consultaBase, $origenFiltro, $metodoFiltro);

        $consultaHistorial = (clone $consultaBase)->with($relaciones);
        $this->aplicarBusqueda($consultaHistorial, $buscar);

        $historial = $consultaHistorial
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8)
            ->withQueryString();

        $historial->each(function (Pedido $pedido): void {
            $resumen = $pedido->detalles
                ->map(fn (DetallePedido $detalle): string => $detalle->cantidad.'x '.(
                    $detalle->tipo_item === 'menu'
                        ? ($detalle->menu->titulo ?? 'Menú del día')
                        : ($detalle->producto->nombre ?? 'Producto')
                ))
                ->implode(', ');

            $pedido->setAttribute('resumen', $resumen !== '' ? $resumen : 'Consulta en caja');
        });

        $consultaArqueo = (clone $consultaBase)->where('estado', 'entregado');
        $arqueo = [
            'efectivo' => (float) (clone $consultaArqueo)->where('metodo_pago', Pedido::METODO_EFECTIVO)->sum('total'),
            'billeteras' => (float) (clone $consultaArqueo)->where('metodo_pago', Pedido::METODO_YAPE_PLIN)->sum('total'),
            'tarjeta' => (float) (clone $consultaArqueo)->where('metodo_pago', Pedido::METODO_TARJETA)->sum('total'),
            'tickets' => (clone $consultaArqueo)->count(),
        ];

        return view('empleado.historial', [
            'historial' => $historial,
            'buscar' => $buscar,
            'fechaHistorial' => $fechaHistorial,
            'origenFiltro' => $origenFiltro,
            'metodoFiltro' => $metodoFiltro,
            'arqueo' => $arqueo,
        ]);
    }

    /**
     * @param  Builder<Pedido>  $query
     */
    private function aplicarFiltros(Builder $query, string $origenFiltro, string $metodoFiltro): void
    {
        $query->when($origenFiltro !== 'todos', fn (Builder $query): Builder => $query->where('origen', $origenFiltro))
            ->when($metodoFiltro !== 'todos', fn (Builder $query): Builder => $query->where('metodo_pago', $metodoFiltro));
    }

    /**
     * @param  Builder<Pedido>  $query
     */
    private function aplicarBusqueda(Builder $query, string $buscar): void
    {
        if ($buscar === '') {
            return;
        }

        if (ctype_digit($buscar)) {
            $query->where(function (Builder $query) use ($buscar): void {
                $query->where('id', (int) $buscar)
                    ->orWhere('codigo_transaccion', 'like', '%'.$buscar.'%');
            });

            return;
        }

        $query->where(function (Builder $query) use ($buscar): void {
            $query->whereHas('cliente', function (Builder $query) use ($buscar): void {
                $query->where('name', 'like', '%'.$buscar.'%')
                    ->orWhere('email', 'like', '%'.$buscar.'%');
            })->orWhere('cliente_nombre_caja', 'like', '%'.$buscar.'%')
                ->orWhere('cliente_codigo', 'like', '%'.$buscar.'%')
                ->orWhere('codigo_transaccion', 'like', '%'.$buscar.'%');
        });
    }
}
