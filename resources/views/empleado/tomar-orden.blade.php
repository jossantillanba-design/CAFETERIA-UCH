<x-layouts.app>
    <x-empleado-nav />

    @php
        $menusPayload = $menus->map(function ($menu): array {
            return [
                'id' => $menu->id,
                'titulo' => $menu->titulo,
                'etiqueta' => $menu->etiqueta ?: ucfirst($menu->tipo_menu),
                'precioBase' => (float) $menu->precio_base,
                'precioVariable' => (bool) $menu->es_precio_variable,
                'agotado' => (bool) $menu->agotado,
                'opciones' => $menu->opciones
                    ->filter(fn ($opcion): bool => $opcion->habilitado && $opcion->componente !== null)
                    ->groupBy(fn ($opcion): string => $opcion->componente->tiempo)
                    ->map(fn ($grupo): array => $grupo->map(fn ($opcion): array => [
                        'id' => $opcion->componente_id,
                        'nombre' => $opcion->componente->nombre,
                        'precio' => (float) $opcion->precio_opcion,
                        'stock' => $opcion->stock_raciones,
                        'agotado' => $opcion->stock_raciones !== null && $opcion->stock_raciones <= 0,
                    ])->values()->all())
                    ->all(),
            ];
        })->values()->all();

        $productosPayload = $productos->map(fn ($producto): array => [
            'id' => $producto->id,
            'nombre' => $producto->nombre,
            'descripcion' => $producto->descripcion,
            'precio' => (float) $producto->precio,
            'stock' => (int) $producto->stock_actual,
            'categoria' => $producto->categoria?->nombre ?? 'Otros',
            'imagen' => $producto->imagen_url,
        ])->values()->all();

        $productosPorCategoria = $productos
            ->groupBy(fn ($producto): string => $producto->categoria?->nombre ?? 'Otros')
            ->sortBy(fn ($grupo): int => $grupo->first()->categoria?->orden ?? 999);

        $ahora = now('America/Lima');
    @endphp

    <div class="mx-auto w-full max-w-[1600px] px-4 py-6 sm:px-6 lg:px-8">
        <x-flash-message />

        <header class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="flex items-center gap-2 text-label-md font-bold uppercase tracking-widest text-uch-teal">
                    <span class="material-symbols-outlined text-[18px]">point_of_sale</span>
                    Módulo 1 · Mostrador
                </p>
                <h1 class="mt-1 font-rubik text-headline-lg-mobile tracking-tight text-uch-navy lg:text-headline-lg">Tomar orden</h1>
                <p class="text-body-md text-uch-muted">Arma el ticket, identifica al cliente y cobra antes de enviarlo a cocina.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-uch-teal/10 px-3 py-1 text-label-md font-semibold text-[#008779]">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-uch-teal"></span>
                    Caja abierta
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-uch-surface px-3 py-1 text-label-md font-semibold text-uch-muted shadow-sm">
                    <span class="material-symbols-outlined text-[16px]">schedule</span>
                    {{ $ahora->format('g:i a') }}
                </span>
                <a href="{{ route('empleado.pedidos.index') }}"
                   class="inline-flex shrink-0 items-center gap-2 rounded-[10px] border border-uch-border bg-uch-surface px-4 py-2.5 text-label-lg font-semibold text-uch-navy transition-colors hover:border-uch-blue">
                    <span class="material-symbols-outlined text-[20px]">shopping_bag</span>
                    Pedidos en vivo
                </a>
            </div>
        </header>

        <div class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12" x-data="ordenCaja()">
            <!-- CATÁLOGO OPERATIVO -->
            <section class="flex min-w-0 flex-col gap-5 lg:col-span-7" aria-label="Catálogo del día">
                <div class="flex flex-col gap-2 rounded-xl bg-uch-surface p-2 shadow-uch-card sm:flex-row sm:items-center sm:justify-between">
                    <div class="no-scrollbar flex w-full min-w-0 items-center gap-1.5 overflow-x-auto sm:w-auto">
                        <button type="button" @click="categoriaActiva = 'todos'"
                                class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-label-md font-semibold transition-all"
                                :class="categoriaActiva === 'todos' ? 'bg-uch-navy text-white shadow-sm' : 'bg-uch-surface text-uch-muted hover:bg-uch-bg hover:text-uch-navy'">
                            Todos
                        </button>
                        <button type="button" @click="categoriaActiva = 'menus'"
                                class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-label-md font-semibold transition-all"
                                :class="categoriaActiva === 'menus' ? 'bg-uch-navy text-white shadow-sm' : 'bg-uch-surface text-uch-muted hover:bg-uch-bg hover:text-uch-navy'">
                            Menús del día
                        </button>
                        @foreach ($productosPorCategoria as $nombreCategoria => $productosCategoria)
                            <button type="button" @click="categoriaActiva = 'cat-{{ $loop->index }}'"
                                    class="whitespace-nowrap rounded-full px-3.5 py-1.5 text-label-md font-semibold transition-all"
                                    :class="categoriaActiva === 'cat-{{ $loop->index }}' ? 'bg-uch-navy text-white shadow-sm' : 'bg-uch-surface text-uch-muted hover:bg-uch-bg hover:text-uch-navy'">
                                {{ $nombreCategoria }}
                            </button>
                        @endforeach
                    </div>
                    <div class="relative w-full shrink-0 sm:w-56 2xl:w-64">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-uch-muted material-symbols-outlined">search</span>
                        <input type="search" x-model="buscarProducto" placeholder="Buscar plato o producto..."
                               class="w-full rounded-full border-0 bg-uch-bg py-2 pl-9 pr-3 text-body-sm text-uch-text placeholder:text-uch-muted focus:bg-uch-surface focus:ring-2 focus:ring-uch-blue">
                    </div>
                </div>

                <div x-show="(buscarProducto.trim() !== '' && menusVisibles().length > 0) || (buscarProducto.trim() === '' && (categoriaActiva === 'todos' || categoriaActiva === 'menus'))"
                     class="flex flex-col gap-4 rounded-card bg-uch-surface p-4 shadow-uch-card sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-uch-navy/10 text-uch-navy">
                                <span class="material-symbols-outlined text-[20px]">restaurant_menu</span>
                            </span>
                            <h2 class="font-rubik text-headline-sm text-uch-navy">Menús armables del día</h2>
                        </div>
                        <span class="rounded-full bg-uch-blue/10 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wide text-uch-blue">
                            {{ $menus->count() }} modalidades
                        </span>
                    </div>

                    @if ($menus->isNotEmpty())
                        <div class="grid grid-cols-1 gap-2 sm:grid-cols-2 2xl:grid-cols-3">
                            @foreach ($menus as $menu)
                                <button type="button" @click="seleccionarMenu({{ $menu->id }})"
                                        data-nombre="{{ mb_strtolower($menu->titulo) }}"
                                        x-show="buscarProducto.trim() === '' || $el.dataset.nombre.includes(buscarProducto.trim().toLowerCase())"
                                        class="flex flex-col justify-between rounded-lg border p-3 text-left transition-all duration-150"
                                        :class="menuSeleccionadoId === {{ $menu->id }} ? 'border-uch-blue bg-uch-blue/10 shadow-sm' : 'border-uch-border bg-uch-surface hover:bg-uch-bg'">
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="min-w-0 flex-1 truncate font-rubik text-body-md font-bold text-uch-navy">{{ $menu->titulo }}</span>
                                        @if ($menu->agotado)
                                            <span class="shrink-0 rounded bg-uch-coral/10 px-1.5 py-0.5 text-[10px] font-bold text-uch-coral-dark">Agotado</span>
                                        @else
                                            <span x-show="menuSeleccionadoId === {{ $menu->id }}" x-cloak class="shrink-0 rounded bg-uch-blue px-1.5 py-0.5 text-[10px] font-bold text-white">Seleccionado</span>
                                            <span x-show="menuSeleccionadoId !== {{ $menu->id }}" x-cloak class="shrink-0 rounded bg-uch-teal/10 px-1.5 py-0.5 text-[10px] font-bold text-[#008779]">Activo</span>
                                        @endif
                                    </div>
                                    <div class="mt-2 flex items-baseline justify-between gap-2">
                                        <span class="shrink-0 whitespace-nowrap font-rubik text-price-tag font-bold text-uch-blue">
                                            {{ $menu->es_precio_variable ? 'Desde S/ '.number_format($menu->precioVisible(), 2) : 'S/ '.number_format((float) $menu->precio_base, 2) }}
                                        </span>
                                        <span class="min-w-0 truncate text-right text-[11px] text-uch-muted">{{ $menu->etiqueta ?: ucfirst($menu->tipo_menu) }}</span>
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        <div class="flex flex-col gap-2 rounded-lg bg-uch-bg p-3 2xl:flex-row 2xl:items-end">
                            @foreach ($menus as $menu)
                                <div x-show="menuSeleccionadoId === {{ $menu->id }}" x-cloak
                                     class="flex flex-1 flex-col gap-2 2xl:flex-row">
                                    @foreach (['entrada' => 'Entrada', 'fondo' => 'Fondo', 'refresco' => 'Refresco'] as $tiempo => $etiqueta)
                                        @php
                                            $opcionesTiempo = $menu->opciones->filter(
                                                fn ($opcion): bool => $opcion->habilitado && $opcion->componente?->tiempo === $tiempo,
                                            );
                                        @endphp
                                        <label class="flex flex-1 flex-col gap-1">
                                            <span class="text-[11px] font-semibold uppercase tracking-wider text-uch-muted">{{ $loop->iteration }}. {{ $etiqueta }}</span>
                                            <div class="relative">
                                                <select x-model="selecciones[{{ $menu->id }}].{{ $tiempo }}"
                                                        class="w-full appearance-none rounded-lg border-0 bg-uch-surface py-2 pl-3 pr-8 text-body-sm text-uch-text shadow-sm focus:ring-2 focus:ring-uch-blue">
                                                    <option value="">Seleccionar {{ strtolower($etiqueta) }}</option>
                                                    @foreach ($opcionesTiempo as $opcion)
                                                        <option value="{{ $opcion->componente_id }}"
                                                                @if ($opcion->stock_raciones !== null && $opcion->stock_raciones <= 0) disabled @endif>
                                                            {{ $opcion->componente->nombre }}{{ $opcion->stock_raciones !== null ? ' ('.$opcion->stock_raciones.' rac.)' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="material-symbols-outlined pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-[18px] text-uch-muted">expand_more</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            @endforeach

                            <button type="button" @click="agregarMenu(menuSeleccionadoId)"
                                    :disabled="!menuSeleccionado || menuSeleccionado.agotado"
                                    class="inline-flex h-10 shrink-0 items-center justify-center gap-1.5 rounded-lg bg-uch-navy px-4 text-label-md font-semibold text-white shadow-sm transition-colors hover:bg-uch-blue disabled:cursor-not-allowed disabled:opacity-50">
                                <span class="material-symbols-outlined text-[18px]">add_shopping_cart</span>
                                Agregar menú
                            </button>
                        </div>
                    @else
                        <p class="rounded-lg bg-uch-bg p-4 text-body-sm text-uch-muted">No hay menús activos en el catálogo.</p>
                    @endif
                </div>

                @forelse ($productosPorCategoria as $nombreCategoria => $productosCategoria)
                    <div x-show="(buscarProducto.trim() !== '' && productosVisibles(@js($nombreCategoria)).length > 0) || (buscarProducto.trim() === '' && (categoriaActiva === 'todos' || categoriaActiva === 'cat-{{ $loop->index }}'))"
                         class="flex flex-col gap-3">
                        <div class="flex items-center gap-3">
                            <h3 class="min-w-0 truncate font-rubik text-headline-sm text-uch-navy">{{ $nombreCategoria }}</h3>
                            <div class="h-0.5 flex-1 rounded-full bg-uch-border"></div>
                            <span class="shrink-0 text-[12px] text-uch-muted">{{ $productosCategoria->count() }} opciones</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 md:grid-cols-3 2xl:grid-cols-4">
                            @foreach ($productosCategoria as $producto)
                                @php
                                    $stock = (int) $producto->stock_actual;
                                    $badgeStock = $stock <= (int) $producto->stock_minimo
                                        ? 'bg-uch-coral/90 text-white'
                                        : ($stock <= 10 ? 'bg-uch-amber/90 text-white' : 'bg-uch-surface/90 text-uch-blue');
                                @endphp
                                <div data-nombre="{{ mb_strtolower($producto->nombre) }}"
                                     x-show="buscarProducto.trim() === '' || $el.dataset.nombre.includes(buscarProducto.trim().toLowerCase())"
                                     class="group flex flex-col justify-between overflow-hidden rounded-xl bg-uch-surface shadow-uch-card transition-all duration-200 hover:shadow-uch-card-hover">
                                    <div class="relative h-[92px] w-full overflow-hidden bg-uch-bg">
                                        @if ($producto->imagen_url)
                                            <img src="{{ $producto->imagen_url }}" alt="{{ $producto->nombre }}" loading="lazy"
                                                 class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-uch-blue/10 via-uch-cyan/10 to-uch-teal/10 text-uch-blue">
                                                <span class="material-symbols-outlined text-[36px]">restaurant</span>
                                            </div>
                                        @endif
                                        <span class="absolute right-1.5 top-1.5 rounded px-1.5 py-0.5 text-[10px] font-bold shadow-sm backdrop-blur-sm {{ $badgeStock }}">
                                            {{ $stock }} disp.
                                        </span>
                                    </div>
                                    <div class="flex flex-col gap-1 p-2.5">
                                        <h4 class="truncate text-[13px] font-bold leading-tight text-uch-navy">{{ $producto->nombre }}</h4>
                                        <div class="mt-1 flex items-center justify-between gap-2">
                                            <span class="whitespace-nowrap font-rubik text-label-lg font-bold text-uch-blue">S/ {{ number_format((float) $producto->precio, 2) }}</span>
                                            <button type="button" @click="agregarProducto({{ $producto->id }})" title="Agregar a la orden"
                                                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-uch-blue/10 text-uch-blue transition-colors hover:bg-uch-blue hover:text-white">
                                                <span class="material-symbols-outlined text-[18px]">add</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="rounded-card bg-uch-surface p-4 text-body-sm text-uch-muted shadow-uch-card">No hay productos con stock disponible.</p>
                @endforelse
            </section>

            <!-- TICKET EN MEMORIA -->
            <aside class="lg:col-span-5">
                <form method="POST" action="{{ route('empleado.tomar-orden.store') }}"
                      class="flex flex-col gap-4 rounded-card bg-uch-surface p-4 shadow-uch-card sm:p-5">
                    @csrf

                    <div class="flex flex-col gap-1 rounded-xl bg-uch-bg p-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex min-w-0 items-center gap-2">
                                <span class="font-rubik text-title-dish font-bold tracking-tight text-uch-navy">TICKET DE VENTA</span>
                                <span class="shrink-0 rounded-full bg-uch-blue px-2 py-0.5 text-[11px] font-bold tracking-wider text-white">AL COBRAR</span>
                            </div>
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-uch-border/60 text-uch-muted">
                                <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                            </span>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-x-2 gap-y-0.5 pt-1 text-[12px] text-uch-muted">
                            <span class="font-semibold text-uch-navy">GRUPO HASP SERVICE • Cafetería UCH</span>
                            <span>Hoy, {{ $ahora->format('g:i a') }} • {{ auth()->user()->name }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wide text-uch-muted">Cliente</span>
                            <button type="button" @click="limpiarCliente()"
                                    class="shrink-0 whitespace-nowrap text-label-md font-semibold text-uch-blue hover:underline">
                                Cliente sin registro
                            </button>
                        </div>

                        <div class="grid grid-cols-1 gap-2 2xl:grid-cols-2">
                            <div class="block" @click.outside="cerrarResultados()">
                                <label for="cliente_nombre" class="mb-1 block text-[11px] font-semibold text-uch-muted">Nombre del cliente *</label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-uch-muted">
                                        <span class="material-symbols-outlined text-[18px]">search</span>
                                    </span>
                                    <input id="cliente_nombre" type="text" name="cliente_nombre_caja" x-model="clienteNombre"
                                           @input="alEscribirNombre()"
                                           @focus="mostrarResultados = true; buscarClientes()"
                                           @keydown.escape="cerrarResultados()"
                                           @keydown.enter.prevent="cerrarResultados()"
                                           maxlength="120" required autocomplete="off" placeholder="Busca o escribe el nombre"
                                           class="w-full rounded-lg border-0 bg-uch-bg py-1.5 pl-9 pr-3 text-body-md text-uch-text placeholder:text-uch-muted focus:bg-uch-surface focus:ring-2 focus:ring-uch-blue">
                                    <input type="hidden" name="cliente_id" :value="clienteId">

                                    <div x-show="mostrarResultados" x-cloak
                                         class="absolute z-30 mt-1 max-h-56 w-full overflow-y-auto rounded-lg border border-uch-border bg-uch-surface shadow-uch-card">
                                        <template x-if="buscandoCliente">
                                            <p class="px-3 py-2 text-body-sm text-uch-muted">Buscando...</p>
                                        </template>
                                        <template x-if="!buscandoCliente && resultadosCliente.length === 0">
                                            <p class="px-3 py-2 text-body-sm text-uch-muted">Sin coincidencias. Puedes escribir el nombre manualmente.</p>
                                        </template>
                                        <template x-for="cliente in resultadosCliente" :key="cliente.id">
                                            <button type="button" @click="seleccionarCliente(cliente)"
                                                    class="flex w-full flex-col items-start gap-0.5 px-3 py-2 text-left transition-colors hover:bg-uch-bg">
                                                <span class="w-full truncate text-body-sm font-semibold text-uch-navy" x-text="cliente.name"></span>
                                                <span class="w-full truncate text-body-sm text-uch-muted" x-text="(cliente.email || '') + (cliente.codigo_estudiante ? ' · ' + cliente.codigo_estudiante : '')"></span>
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                            <div class="block">
                                <label for="cliente_codigo" class="mb-1 block text-[11px] font-semibold text-uch-muted">Código UCH / DNI *</label>
                                <input id="cliente_codigo" type="text" name="cliente_codigo" x-model="clienteCodigo"
                                       maxlength="30" required autocomplete="off" placeholder="Ej. 20231234"
                                       class="w-full rounded-lg border-0 bg-uch-bg px-3 py-1.5 text-body-md text-uch-text placeholder:text-uch-muted focus:bg-uch-surface focus:ring-2 focus:ring-uch-blue">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-1 rounded-xl bg-uch-bg p-1">
                            <button type="button" @click="tipoConsumo = 'salon'"
                                    class="flex items-center justify-center gap-1.5 rounded-lg py-1.5 text-label-md font-semibold transition-all"
                                    :class="tipoConsumo === 'salon' ? 'bg-uch-navy text-white shadow-sm' : 'text-uch-muted hover:bg-uch-surface hover:text-uch-navy'">
                                <span class="material-symbols-outlined text-[18px]">table_bar</span>
                                En salón
                            </button>
                            <button type="button" @click="tipoConsumo = 'llevar'"
                                    class="flex items-center justify-center gap-1.5 rounded-lg py-1.5 text-label-md font-semibold transition-all"
                                    :class="tipoConsumo === 'llevar' ? 'bg-uch-navy text-white shadow-sm' : 'text-uch-muted hover:bg-uch-surface hover:text-uch-navy'">
                                <span class="material-symbols-outlined text-[18px]">takeout_dining</span>
                                Para llevar
                            </button>
                        </div>
                        <input type="hidden" name="tipo_consumo" :value="tipoConsumo">
                    </div>

                    <div class="flex flex-col gap-2">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wide text-uch-muted">Consumos</span>
                            <span class="rounded-full bg-uch-bg px-2 py-0.5 text-[11px] font-semibold text-uch-muted" x-text="cantidadItems + ' ítems'"></span>
                        </div>
                        <div class="flex max-h-[260px] flex-col gap-2 overflow-y-auto pr-1">
                            <template x-if="items.length === 0">
                                <div class="rounded-xl border border-dashed border-uch-border bg-uch-bg/60 px-4 py-8 text-center">
                                    <span class="material-symbols-outlined text-[32px] text-uch-muted">receipt_long</span>
                                    <p class="mt-1 text-body-sm font-semibold text-uch-navy">Aún no hay consumos.</p>
                                    <p class="text-[11px] text-uch-muted">Agrega un menú o un producto del catálogo.</p>
                                </div>
                            </template>
                            <template x-for="(item, index) in items" :key="index">
                                <div class="flex items-start justify-between gap-2 rounded-xl bg-uch-bg/60 p-3">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-body-md font-bold text-uch-navy" x-text="item.nombre"></p>
                                        <p class="truncate text-[11px] text-uch-muted" x-text="item.detalle"></p>
                                        <div class="mt-1.5 flex items-center gap-1.5">
                                            <button type="button" @click="item.cantidad = Math.max(1, Number(item.cantidad) - 1)"
                                                    class="flex h-6 w-6 items-center justify-center rounded-md bg-uch-surface text-sm font-bold text-uch-muted shadow-sm transition-colors hover:text-uch-navy">−</button>
                                            <span class="min-w-[1.5rem] px-1.5 text-center text-label-md font-bold text-uch-navy" x-text="item.cantidad"></span>
                                            <button type="button" @click="item.cantidad = Math.min(50, Number(item.cantidad) + 1)"
                                                    class="flex h-6 w-6 items-center justify-center rounded-md bg-uch-surface text-sm font-bold text-uch-muted shadow-sm transition-colors hover:text-uch-navy">+</button>
                                        </div>
                                    </div>
                                    <div class="flex shrink-0 flex-col items-end gap-2">
                                        <span class="whitespace-nowrap font-rubik text-title-dish font-bold text-uch-navy" x-text="'S/ '+(item.precio*item.cantidad).toFixed(2)"></span>
                                        <button type="button" @click="quitar(index)" title="Eliminar consumo"
                                                class="rounded p-1 text-uch-coral transition-colors hover:bg-uch-coral/10 hover:text-uch-coral-dark">
                                            <span class="material-symbols-outlined text-[18px]">delete</span>
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <template x-for="(item, index) in items" :key="'hidden-'+index">
                            <div>
                                <input type="hidden" :name="'productos['+index+'][tipo]'" :value="item.tipo">
                                <input type="hidden" :name="'productos['+index+'][cantidad]'" :value="item.cantidad">
                                <input type="hidden" :name="'productos['+index+'][id]'" :value="item.tipo === 'producto' ? item.id : ''">
                                <input type="hidden" :name="'productos['+index+'][menu_id]'" :value="item.tipo === 'menu' ? item.menu_id : ''">
                                <template x-if="item.tipo === 'menu'">
                                    <div>
                                        <input type="hidden" :name="'productos['+index+'][opciones][entrada]'" :value="item.opciones.entrada">
                                        <input type="hidden" :name="'productos['+index+'][opciones][fondo]'" :value="item.opciones.fondo">
                                        <input type="hidden" :name="'productos['+index+'][opciones][refresco]'" :value="item.opciones.refresco">
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-col gap-1.5 rounded-xl bg-uch-bg p-3">
                        <div class="flex items-center justify-between text-label-md text-uch-muted">
                            <span>Cant. de ítems</span>
                            <span class="font-semibold text-uch-text" x-text="cantidadItems"></span>
                        </div>
                        <div class="flex items-center justify-between text-label-md text-uch-muted">
                            <span>Subtotal de venta</span>
                            <span class="font-semibold text-uch-text" x-text="'S/ '+subtotal.toFixed(2)"></span>
                        </div>
                        <div class="flex items-center justify-between text-label-md text-uch-muted">
                            <span>IGV (18%)</span>
                            <span class="font-semibold text-uch-text" x-text="'S/ '+igv.toFixed(2)"></span>
                        </div>
                        <div class="mt-1 flex items-baseline justify-between border-t border-uch-border pt-2">
                            <span class="font-rubik text-title-dish font-bold uppercase text-uch-navy">Total a pagar</span>
                            <span class="whitespace-nowrap font-rubik text-headline-sm font-extrabold tracking-tight text-uch-navy" x-text="'S/ '+total.toFixed(2)"></span>
                        </div>
                        <p class="text-right text-[10px] text-uch-muted">Los precios incluyen IGV.</p>
                    </div>

                    <div class="flex flex-col gap-2">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-uch-muted">Método de pago</span>
                        <div class="grid grid-cols-3 gap-2">
                            <template x-for="opcion in [{valor:'efectivo', etiqueta:'Efectivo', icono:'payments'}, {valor:'yape_plin', etiqueta:'Yape / Plin', icono:'qr_code_scanner'}, {valor:'tarjeta', etiqueta:'Tarjeta POS', icono:'credit_card'}]" :key="opcion.valor">
                                <label class="flex cursor-pointer flex-col items-center gap-1 rounded-xl p-2 text-center transition-all"
                                       :class="metodoPago === opcion.valor ? 'bg-uch-blue/10 text-uch-blue ring-1 ring-uch-blue' : 'bg-uch-bg text-uch-muted hover:bg-uch-border/40 hover:text-uch-navy'">
                                    <input type="radio" name="metodo_pago" :value="opcion.valor" x-model="metodoPago" class="sr-only">
                                    <span class="material-symbols-outlined text-[20px]" x-text="opcion.icono"></span>
                                    <span class="text-[11px] font-bold" x-text="opcion.etiqueta"></span>
                                </label>
                            </template>
                        </div>
                    </div>

                    <div x-show="metodoPago === 'efectivo'" x-cloak class="grid grid-cols-2 items-center gap-3 rounded-xl bg-uch-bg/70 p-3">
                        <label class="flex flex-col gap-1">
                            <span class="text-[11px] font-semibold text-uch-muted">Monto recibido</span>
                            <div class="relative">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 font-rubik text-label-md text-uch-muted">S/</span>
                                <input type="number" name="monto_recibido" x-model="montoRecibido" step="0.01" min="0"
                                       :required="metodoPago === 'efectivo'" :min="total.toFixed(2)" placeholder="0.00"
                                       class="w-full rounded-lg border-0 bg-uch-surface py-1.5 pl-8 pr-2 font-rubik text-title-dish font-bold text-uch-navy focus:ring-2 focus:ring-uch-blue">
                            </div>
                        </label>
                        <div class="flex flex-col gap-1 text-right">
                            <span class="text-[11px] font-semibold text-uch-muted">Vuelto a entregar</span>
                            <span class="inline-flex items-center justify-end rounded-lg bg-uch-surface px-2.5 py-1 font-rubik text-title-dish font-bold text-[#008779] shadow-sm" x-text="'S/ '+vuelto.toFixed(2)"></span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 pt-1">
                        <button type="submit" :disabled="items.length === 0 || total <= 0 || !clienteNombre.trim() || !clienteCodigo.trim()"
                                class="flex w-full items-center justify-center gap-2 rounded-xl bg-uch-coral px-4 py-3.5 text-label-lg font-bold text-white shadow-md transition-all hover:bg-uch-coral-dark hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-50">
                            <span class="material-symbols-outlined text-[22px]">check_circle</span>
                            Confirmar y emitir ticket
                        </button>
                        <button type="button" @click="cancelarOrden()"
                                class="w-full rounded-xl bg-uch-bg px-4 py-2 text-label-lg font-semibold text-uch-muted transition-colors hover:bg-uch-border/40 hover:text-uch-navy">
                            Cancelar orden
                        </button>
                        <p class="text-center text-[10px] text-uch-muted">Al confirmar se imprime el ticket automáticamente.</p>
                    </div>
                </form>
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            const menusCaja = @js($menusPayload);
            const productosCaja = @js($productosPayload);
            const clientesBuscarUrl = @js(route('empleado.clientes.buscar'));

            function ordenCaja() {
                return {
                    menus: menusCaja,
                    productos: productosCaja,
                    selecciones: {},
                    items: [],
                    menuSeleccionadoId: null,
                    buscarProducto: '',
                    categoriaActiva: 'todos',
                    clienteId: '',
                    clienteNombre: '',
                    clienteCodigo: '',
                    resultadosCliente: [],
                    buscandoCliente: false,
                    mostrarResultados: false,
                    temporizadorBusqueda: null,
                    tipoConsumo: 'salon',
                    metodoPago: 'efectivo',
                    montoRecibido: '',

                    init() {
                        this.menus.forEach((menu) => {
                            this.selecciones[menu.id] = { entrada: '', fondo: '', refresco: '' };
                        });

                        const primeraDisponible = this.menus.find((menu) => !menu.agotado) ?? this.menus[0] ?? null;
                        this.menuSeleccionadoId = primeraDisponible ? primeraDisponible.id : null;
                    },

                    get cantidadItems() {
                        return this.items.reduce((suma, item) => suma + Number(item.cantidad || 0), 0);
                    },

                    get total() {
                        return this.items.reduce((suma, item) => suma + Number(item.precio) * Number(item.cantidad), 0);
                    },

                    get subtotal() {
                        return Math.round((this.total / 1.18) * 100) / 100;
                    },

                    get igv() {
                        return Math.round((this.total - this.subtotal) * 100) / 100;
                    },

                    get vuelto() {
                        if (this.metodoPago !== 'efectivo' || this.montoRecibido === '' || this.montoRecibido === null) {
                            return 0;
                        }

                        return Math.max(0, Number(this.montoRecibido) - this.total);
                    },

                    get menuSeleccionado() {
                        return this.menus.find((menu) => menu.id === this.menuSeleccionadoId) ?? null;
                    },

                    seleccionarMenu(menuId) {
                        this.menuSeleccionadoId = menuId;
                    },

                    menusVisibles() {
                        const busqueda = this.buscarProducto.trim().toLowerCase();

                        return this.menus.filter((menu) => busqueda === '' || menu.titulo.toLowerCase().includes(busqueda));
                    },

                    productosVisibles(categoria) {
                        const busqueda = this.buscarProducto.trim().toLowerCase();

                        return this.productos.filter((producto) => {
                            const coincideCategoria = producto.categoria === categoria;
                            const coincideBusqueda = busqueda === '' || producto.nombre.toLowerCase().includes(busqueda);

                            return coincideCategoria && coincideBusqueda;
                        });
                    },

                    cerrarResultados() {
                        this.mostrarResultados = false;
                        clearTimeout(this.temporizadorBusqueda);
                    },

                    alEscribirNombre() {
                        this.clienteId = '';
                        this.mostrarResultados = true;
                        clearTimeout(this.temporizadorBusqueda);
                        this.temporizadorBusqueda = setTimeout(() => this.buscarClientes(), 300);
                    },

                    async buscarClientes() {
                        if (! this.mostrarResultados) {
                            return;
                        }

                        this.buscandoCliente = true;

                        try {
                            const respuesta = await fetch(
                                `${clientesBuscarUrl}?q=${encodeURIComponent(this.clienteNombre.trim())}`,
                                { headers: { Accept: 'application/json' } },
                            );

                            this.resultadosCliente = respuesta.ok ? await respuesta.json() : [];
                        } catch (error) {
                            this.resultadosCliente = [];
                        } finally {
                            this.buscandoCliente = false;
                        }
                    },

                    seleccionarCliente(cliente) {
                        clearTimeout(this.temporizadorBusqueda);
                        this.clienteId = cliente.id;
                        this.clienteNombre = cliente.name;
                        this.clienteCodigo = cliente.codigo_estudiante || '';
                        this.resultadosCliente = [];
                        this.mostrarResultados = false;
                    },

                    limpiarCliente() {
                        clearTimeout(this.temporizadorBusqueda);
                        this.clienteId = '';
                        this.clienteNombre = '';
                        this.clienteCodigo = '';
                        this.resultadosCliente = [];
                        this.mostrarResultados = false;
                    },

                    agregarMenu(menuId) {
                        const menu = this.menus.find((item) => item.id === menuId);
                        const seleccion = this.selecciones[menuId] || {};

                        if (!menu) {
                            return;
                        }

                        const entrada = Number(seleccion.entrada || 0);
                        const fondo = Number(seleccion.fondo || 0);
                        const refresco = Number(seleccion.refresco || 0);

                        if (!entrada || !fondo || !refresco) {
                            window.alert('Selecciona entrada, fondo y refresco antes de agregar el menú.');

                            return;
                        }

                        const nombres = {};
                        let precio = Number(menu.precioBase);

                        ['entrada', 'fondo', 'refresco'].forEach((tiempo) => {
                            const opcion = ((menu.opciones || {})[tiempo] || []).find((item) => item.id === seleccion[tiempo]);
                            nombres[tiempo] = opcion ? opcion.nombre : 'Opción';

                            if (tiempo === 'fondo' && menu.precioVariable && opcion) {
                                precio = Number(opcion.precio);
                            }
                        });

                        this.items.push({
                            tipo: 'menu',
                            menu_id: menu.id,
                            id: '',
                            cantidad: 1,
                            opciones: { entrada, fondo, refresco },
                            nombre: menu.titulo,
                            detalle: `${nombres.entrada} + ${nombres.fondo} + ${nombres.refresco}`,
                            precio,
                        });

                        this.selecciones[menuId] = { entrada: '', fondo: '', refresco: '' };
                    },

                    agregarProducto(productoId) {
                        const producto = this.productos.find((item) => item.id === productoId);

                        if (!producto || producto.stock <= 0) {
                            return;
                        }

                        this.items.push({
                            tipo: 'producto',
                            id: producto.id,
                            menu_id: '',
                            cantidad: 1,
                            opciones: null,
                            nombre: producto.nombre,
                            detalle: producto.descripcion || 'Adicional al paso',
                            precio: Number(producto.precio),
                        });
                    },

                    quitar(index) {
                        this.items.splice(index, 1);
                    },

                    cancelarOrden() {
                        if (!window.confirm('¿Cancelar la orden actual?')) {
                            return;
                        }

                        clearTimeout(this.temporizadorBusqueda);
                        this.items = [];
                        this.clienteId = '';
                        this.clienteNombre = '';
                        this.clienteCodigo = '';
                        this.resultadosCliente = [];
                        this.mostrarResultados = false;
                        this.tipoConsumo = 'salon';
                        this.metodoPago = 'efectivo';
                        this.montoRecibido = '';
                        this.menus.forEach((menu) => {
                            this.selecciones[menu.id] = { entrada: '', fondo: '', refresco: '' };
                        });
                    },
                };
            }
        </script>
    @endpush
</x-layouts.app>
