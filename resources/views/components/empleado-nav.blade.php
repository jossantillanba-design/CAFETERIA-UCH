@auth
    @if (auth()->user()->rol === 'empleado')
        @php
            $enlaces = [
                [
                    'ruta' => route('empleado.tomar-orden.create'),
                    'patron' => 'empleado/tomar-orden*',
                    'etiqueta' => 'Tomar orden',
                    'icono' => 'point_of_sale',
                ],
                [
                    'ruta' => route('empleado.pedidos.index'),
                    'patron' => 'empleado/pedidos*',
                    'etiqueta' => 'Pedidos en vivo',
                    'icono' => 'shopping_bag',
                    'badge' => true,
                ],
                [
                    'ruta' => route('empleado.historial.index'),
                    'patron' => 'empleado/historial*',
                    'etiqueta' => 'Historial de pedidos',
                    'icono' => 'history',
                ],
            ];

            $pendientes = $pedidosPendientes ?? 0;

            $partesNombreEmpleado = preg_split('/\s+/', trim(auth()->user()->name));
            $inicialesEmpleado = mb_strtoupper(mb_substr($partesNombreEmpleado[0] ?? '', 0, 1).mb_substr($partesNombreEmpleado[1] ?? '', 0, 1));
        @endphp

        <aside class="no-print fixed inset-y-0 left-0 z-50 flex sidebar-panel flex-col overflow-hidden border-r border-white/5 bg-uch-navy shadow-uch-card">
            <div class="flex items-center bg-uch-navy-dark px-3 py-5">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-uch-teal font-rubik font-bold text-white">UCH</span>
                <div class="sidebar-label min-w-0">
                    <p class="truncate font-rubik text-body-md font-bold uppercase tracking-wide text-white">Grupo HASP Service</p>
                    <p class="truncate text-body-sm text-white/60">Campus Los Olivos</p>
                </div>
            </div>

            <nav class="no-scrollbar flex-1 overflow-y-auto px-2 py-4 lg:px-3">
                <p class="sidebar-section-title text-label-md uppercase tracking-widest text-white/45">Operación</p>
                <div class="space-y-1">
                    @foreach ($enlaces as $enlace)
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
                    @endforeach
                </div>
            </nav>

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
