<x-layouts.app>
    <x-empleado-nav />

    <style>
        @media print {
            @page {
                size: 80mm auto;
                margin: 3mm;
            }

            body {
                background: #FFFFFF !important;
            }

            main {
                padding: 0 !important;
            }

            .ticket-80 {
                width: 80mm !important;
                max-width: 80mm !important;
                margin: 0 !important;
                border: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }
        }
    </style>

    @php
        $estilosEstado = [
            'pendiente' => ['etiqueta' => 'bg-uch-amber/15 text-[#B45309]', 'punto' => 'bg-uch-amber', 'texto' => 'Pendiente'],
            'en_preparacion' => ['etiqueta' => 'bg-uch-cyan/15 text-[#0060A9]', 'punto' => 'bg-uch-cyan', 'texto' => 'En preparación'],
            'listo' => ['etiqueta' => 'bg-uch-teal/15 text-[#008779]', 'punto' => 'bg-uch-teal', 'texto' => 'Listo en barra'],
            'entregado' => ['etiqueta' => 'bg-uch-teal/15 text-[#008779]', 'punto' => 'bg-uch-teal', 'texto' => 'Entregado'],
            'cancelado' => ['etiqueta' => 'bg-uch-coral/10 text-uch-coral-dark', 'punto' => 'bg-uch-coral', 'texto' => 'Anulado'],
        ];

        $estilo = $estilosEstado[$pedido->estado] ?? $estilosEstado['pendiente'];
        $esMostrador = $pedido->esDeEmpleado();
        $nombreCliente = $pedido->nombre_cliente;
        $codigoCliente = $pedido->codigo_cliente;
        $cajero = $esMostrador ? ($pedido->atendidoPor?->name ?? 'Caja') : 'Autoservicio web';
        $fechaPedido = $pedido->created_at->copy()->timezone('America/Lima');

        $metodosPago = [
            'efectivo' => 'Efectivo',
            'yape_plin' => 'Yape/Plin',
            'tarjeta' => 'Tarjeta POS',
        ];
        $metodoPago = $metodosPago[$pedido->metodo_pago] ?? ($pedido->metodo_pago ?: 'Sin registro');
        $cantidadItems = (int) $pedido->detalles->sum('cantidad');
    @endphp

    <div class="mx-auto w-full max-w-[1100px] px-4 py-6 sm:px-6 lg:px-8">
        <section class="no-print mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('empleado.pedidos.index') }}"
                   class="group inline-flex items-center gap-1.5 text-label-lg text-uch-blue transition-colors hover:text-uch-navy">
                    <span class="material-symbols-outlined text-[18px] transition-transform group-hover:-translate-x-1">arrow_back</span>
                    Volver a pedidos en vivo
                </a>
                <h1 class="mt-2 font-rubik text-headline-lg-mobile tracking-tight text-uch-navy lg:text-headline-lg">
                    Ticket {{ $codigoOperacion }}
                </h1>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('empleado.tomar-orden.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-label-lg font-bold text-white transition-all active:scale-95"
                   style="background: var(--hasp-brand, #C8511B);">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    Nueva orden
                </a>
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-label-md font-bold {{ $estilo['etiqueta'] }}">
                    <span class="h-2 w-2 rounded-full {{ $estilo['punto'] }}"></span>
                    {{ $estilo['texto'] }}
                </span>
                <a href="{{ route('empleado.tomar-orden.create') }}"
                   class="inline-flex items-center gap-2 rounded-lg border border-uch-border bg-uch-surface px-4 py-2.5 text-label-lg font-bold text-uch-navy transition-colors hover:border-uch-blue">
                    <span class="material-symbols-outlined text-[20px]">add</span>
                    Nueva orden
                </a>
                <button type="button" onclick="window.print()"
                        class="inline-flex items-center gap-2 rounded-lg bg-uch-surface px-4 py-2.5 text-label-lg font-bold text-uch-navy shadow-uch-card transition-all hover:bg-uch-bg active:scale-95">
                    <span class="material-symbols-outlined text-[20px] text-uch-blue">print</span>
                    Imprimir ticket
                </button>
            </div>
        </section>

        <article class="ticket-80 print-card mx-auto w-full max-w-[360px] overflow-hidden rounded-card bg-uch-surface shadow-[0_10px_30px_rgba(27,54,104,0.12)]">
            <div class="h-1.5 w-full bg-gradient-to-r from-uch-navy via-uch-blue to-uch-cyan"></div>

            <div class="p-5 text-[12px] leading-snug text-uch-text">
                <header class="border-b border-dashed border-uch-border pb-3 text-center">
                    <p class="font-rubik text-title-dish font-bold tracking-wide text-uch-navy">GRUPO HASP SERVICE</p>
                    <p class="font-semibold text-uch-navy">Cafetería UCH · Comedor Universitario</p>
                    <p class="text-uch-muted">RUC: 20512836471</p>
                    <p class="text-uch-muted">Campus Los Olivos · Pabellón A</p>
                    <p class="mt-2 font-rubik text-body-md font-bold uppercase tracking-widest text-uch-navy">Ticket de venta</p>
                </header>

                <section class="grid grid-cols-[auto_1fr] gap-x-2 gap-y-0.5 border-b border-dashed border-uch-border py-3">
                    <span class="text-uch-muted">N.° de ticket</span>
                    <span class="text-right font-bold text-uch-navy">{{ $codigoOperacion }}</span>
                    <span class="text-uch-muted">Fecha</span>
                    <span class="text-right">{{ $fechaPedido->format('d/m/Y') }}</span>
                    <span class="text-uch-muted">Hora</span>
                    <span class="text-right">{{ $fechaPedido->format('g:i a') }}</span>
                    <span class="text-uch-muted">Cajero</span>
                    <span class="text-right font-semibold">{{ $cajero }}</span>
                    <span class="text-uch-muted">Origen</span>
                    <span class="text-right">{{ $pedido->origen_etiqueta }}</span>
                    <span class="text-uch-muted">Cliente</span>
                    <span class="text-right font-semibold">{{ $nombreCliente }}</span>
                    <span class="text-uch-muted">Código</span>
                    <span class="text-right font-mono">{{ $codigoCliente ?: '—' }}</span>
                    @if ($esMostrador)
                        <span class="text-uch-muted">Modalidad</span>
                        <span class="text-right">{{ $pedido->tipo_consumo === 'llevar' ? 'Para llevar' : 'En salón' }}</span>
                    @endif
                </section>

                <section class="border-b border-dashed border-uch-border py-3">
                    <table class="w-full table-fixed text-[11px]">
                        <thead>
                            <tr class="border-b border-uch-border text-left uppercase tracking-wide text-uch-muted">
                                <th class="w-9 pb-1 font-bold">Cant.</th>
                                <th class="pb-1 font-bold">Descripción</th>
                                <th class="w-16 pb-1 text-right font-bold">Importe</th>
                            </tr>
                        </thead>
                        <tbody class="align-top">
                            @forelse ($pedido->detalles as $detalle)
                                <tr class="border-b border-dashed border-uch-border/70 last:border-0">
                                    <td class="py-1.5 font-semibold">{{ $detalle->cantidad }}</td>
                                    <td class="py-1.5">
                                        <span class="font-semibold text-uch-navy">
                                            {{ $detalle->tipo_item === 'menu' ? ($detalle->menu->titulo ?? 'Menú del día') : ($detalle->producto->nombre ?? 'Producto') }}
                                        </span>
                                        <span class="block text-[10px] leading-tight text-uch-muted">
                                            {{ $detalle->tipo_item === 'menu'
                                                ? ($detalle->detalle_menu ?: 'Menú del día')
                                                : ($detalle->producto->descripcion ?: 'Consumo UCH') }}
                                        </span>
                                    </td>
                                    <td class="py-1.5 text-right font-semibold text-uch-navy">S/ {{ number_format((float) $detalle->subtotal, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-uch-muted">Este ticket no tiene consumos registrados.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </section>

                <section class="space-y-0.5 border-b border-dashed border-uch-border py-3">
                    <div class="flex items-center justify-between text-uch-muted">
                        <span>Cant. de ítems</span>
                        <span class="font-semibold text-uch-text">{{ $cantidadItems }}</span>
                    </div>
                    <div class="flex items-center justify-between text-uch-muted">
                        <span>Subtotal (sin IGV)</span>
                        <span class="font-semibold text-uch-text">S/ {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex items-center justify-between text-uch-muted">
                        <span>IGV (18%)</span>
                        <span class="font-semibold text-uch-text">S/ {{ number_format($igv, 2) }}</span>
                    </div>
                    <div class="mt-1 flex items-center justify-between border-t border-uch-border pt-1.5">
                        <span class="font-rubik text-body-md font-bold uppercase tracking-wide text-uch-navy">Total</span>
                        <span class="font-rubik text-title-dish font-bold text-uch-navy">S/ {{ number_format((float) $pedido->total, 2) }}</span>
                    </div>
                </section>

                <section class="space-y-0.5 py-3">
                    <div class="flex items-center justify-between text-uch-muted">
                        <span>Método de pago</span>
                        <span class="font-semibold text-uch-text">{{ $metodoPago }}</span>
                    </div>
                    @if ($pedido->monto_recibido !== null)
                        <div class="flex items-center justify-between text-uch-muted">
                            <span>Monto recibido</span>
                            <span class="font-semibold text-uch-text">S/ {{ number_format((float) $pedido->monto_recibido, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-uch-muted">
                            <span>Vuelto a entregar</span>
                            <span class="font-semibold text-[#008779]">S/ {{ number_format((float) ($pedido->vuelto ?? 0), 2) }}</span>
                        </div>
                    @endif
                </section>

                <footer class="border-t border-dashed border-uch-border pt-3 text-center">
                    <p class="font-semibold text-uch-navy">¡Gracias por su preferencia!</p>
                    <p class="text-[10px] text-uch-muted">Conserve su ticket para recoger su pedido en barra.</p>
                    <p class="mt-2 font-mono text-[10px] tracking-wider text-uch-muted">OP: {{ $codigoOperacion }}</p>
                </footer>
            </div>
        </article>
    </div>

    @if (request()->boolean('imprimir'))
        @push('scripts')
            <script>
                window.addEventListener('load', () => {
                    window.setTimeout(() => window.print(), 400);
                });
            </script>
        @endpush
    @endif
</x-layouts.app>
