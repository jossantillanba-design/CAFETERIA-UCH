@auth
    @if (in_array(auth()->user()->rol, ['administrador'], true))
        @php
            $secciones = [
                [
                    'titulo' => 'Resumen',
                    'enlaces' => [
                        ['ruta' => '/admin/dashboard', 'patron' => 'admin/dashboard*', 'etiqueta' => 'Inicio', 'icono' => 'dashboard', 'roles' => ['administrador']],
                        ['ruta' => '/admin/pedidos', 'patron' => 'admin/pedidos*', 'etiqueta' => 'Pedidos en vivo', 'icono' => 'shopping_bag', 'roles' => ['administrador'], 'badge' => true],
                        ['ruta' => '/admin/historial-pedidos', 'patron' => 'admin/historial-pedidos*', 'etiqueta' => 'Historial de pedidos', 'icono' => 'history', 'roles' => ['administrador']],
                    ],
                ],
                [
                    'titulo' => 'Menús y catálogo',
                    'enlaces' => [
                        ['ruta' => '/admin/menus', 'patron' => 'admin/menus*', 'etiqueta' => 'Menús del día', 'icono' => 'restaurant', 'roles' => ['administrador']],
                        ['ruta' => '/admin/componentes', 'patron' => 'admin/componentes*', 'etiqueta' => 'Componentes del menú', 'icono' => 'format_list_bulleted', 'roles' => ['administrador']],
                        ['ruta' => '/admin/productos', 'patron' => 'admin/productos*', 'etiqueta' => 'Productos', 'icono' => 'local_cafe', 'roles' => ['administrador']],
                        ['ruta' => '/admin/categorias', 'patron' => 'admin/categorias*', 'etiqueta' => 'Categorías', 'icono' => 'label', 'roles' => ['administrador']],
                    ],
                ],
                [
                    'titulo' => 'Control y operación',
                    'enlaces' => [
                        ['ruta' => '/admin/inventario', 'patron' => 'admin/inventario', 'etiqueta' => 'Inventario', 'icono' => 'inventory_2', 'roles' => ['administrador']],
                        ['ruta' => '/admin/movimientos', 'patron' => 'admin/movimientos*', 'etiqueta' => 'Historial de movimientos', 'icono' => 'history', 'roles' => ['administrador']],
                        ['ruta' => '/admin/clientes', 'patron' => 'admin/clientes*', 'etiqueta' => 'Clientes', 'icono' => 'group', 'roles' => ['administrador']],
                    ],
                ],
            ];

            $pendientes = $pedidosPendientes ?? 0;
        @endphp

        <aside class="no-print fixed inset-y-0 left-0 z-50 flex sidebar-panel flex-col overflow-hidden border-r border-white/5 bg-uch-navy shadow-uch-card">
            <!-- Marca -->
            <div class="flex items-center bg-uch-navy-dark px-3 py-5">
                <a href="/" aria-label="Ir al inicio" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white font-rubik font-bold text-uch-navy">HS</a>
                <div class="sidebar-label min-w-0">
                    <p class="truncate font-rubik text-body-md font-bold uppercase tracking-wide text-white">Grupo HASP Service</p>
                    <p class="truncate text-body-sm text-white/60">Comedor UCH · Administración</p>
                </div>
            </div>

            <!-- Navegación -->
            <nav class="no-scrollbar flex-1 overflow-y-auto px-2 py-4 lg:px-3" aria-label="Navegación del administrador">
                @foreach ($secciones as $seccion)
                    @php
                        $tieneEnlaces = collect($seccion['enlaces'])
                            ->contains(fn (array $enlace): bool => in_array(auth()->user()->rol, $enlace['roles'], true));
                    @endphp

                    @if ($tieneEnlaces)
                        <p class="sidebar-section-title text-label-md uppercase tracking-widest text-white/45">{{ $seccion['titulo'] }}</p>
                        <div class="mb-4 space-y-1 lg:mb-5">
                            @foreach ($seccion['enlaces'] as $enlace)
                                @if (in_array(auth()->user()->rol, $enlace['roles'], true))
                                    @php $activo = request()->is($enlace['patron']); @endphp
                                    <a href="{{ $enlace['ruta'] }}"
                                       @if ($activo) aria-current="page" @endif
                                       title="{{ $enlace['etiqueta'] }}"
                                       class="sidebar-link flex items-center rounded-lg px-3 py-2.5 text-body-sm transition-colors {{ $activo ? 'bg-uch-blue font-semibold text-white shadow-sm' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                                        <span class="material-symbols-outlined shrink-0 text-[20px]">{{ $enlace['icono'] }}</span>
                                        <span class="sidebar-label truncate">{{ $enlace['etiqueta'] }}</span>
                                        @if (! empty($enlace['badge']) && $pendientes > 0)
                                            <span class="sidebar-badge rounded-full bg-uch-coral text-label-md font-bold text-white">{{ $pendientes }}</span>
                                        @endif
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </nav>

            <!-- Usuario -->
            <div class="bg-uch-navy-dark px-3 py-4">
                <div class="sidebar-user flex items-center">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/10">
                        <span class="material-symbols-outlined text-[19px] text-white">person</span>
                    </div>
                    <div class="sidebar-label min-w-0">
                        <p class="truncate text-body-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-body-sm capitalize text-white/55">{{ auth()->user()->rol }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button type="submit" aria-label="Cerrar sesión"
                            class="sidebar-action flex items-center rounded-lg p-2 text-body-sm text-white/70 transition-colors hover:bg-white/10 hover:text-white">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        <span class="sidebar-label">Cerrar sesión</span>
                    </button>
                </form>
            </div>
        </aside>
    @endif
@endauth
