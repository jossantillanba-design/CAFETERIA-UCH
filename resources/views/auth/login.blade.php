<x-guest-layout :full="true" title="Iniciar sesión · Comedor UCH">
    <main class="min-h-screen w-full grid grid-cols-1 lg:grid-cols-2">
        <!-- Panel institucional -->
        <section class="relative bg-gradient-to-br from-uch-navy via-[#162D57] to-uch-blue text-white p-8 sm:p-10 lg:p-12 xl:p-16 flex flex-col justify-between overflow-hidden shadow-2xl">
            <img src="{{ asset('images/login-comedor.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover opacity-45 pointer-events-none">
            <div class="absolute inset-0 pointer-events-none opacity-10 bg-[radial-gradient(circle_at_20%_20%,#00AEEF_0,transparent_45%),radial-gradient(circle_at_80%_60%,#00B4A6_0,transparent_40%)]"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-uch-navy/95 via-uch-navy/70 to-transparent pointer-events-none"></div>
            <div class="absolute -bottom-24 -right-24 w-80 h-80 rounded-full bg-uch-cyan/20 blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-10 -left-10 w-72 h-72 rounded-full bg-uch-teal/20 blur-2xl pointer-events-none"></div>
            <svg class="absolute bottom-0 right-0 w-64 h-64 pointer-events-none opacity-40" viewBox="0 0 200 200" fill="none" aria-hidden="true">
                <polygon points="200,80 200,200 80,200" fill="#00AEEF" fill-opacity="0.25" />
                <polygon points="200,120 200,200 120,200" fill="#00B4A6" fill-opacity="0.35" />
                <polygon points="200,170 200,200 170,200" fill="#E63946" fill-opacity="0.5" />
            </svg>

            <div class="relative z-10">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-white flex items-center justify-center shadow-lg shadow-black/20 p-2 shrink-0">
                        <img src="{{ asset('images/uch-isotipo.svg') }}" alt="Isotipo UCH" class="w-full h-full object-contain">
                    </div>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-rubik font-extrabold text-xl tracking-tight text-white leading-none uppercase">Grupo HASP Service</span>
                            <span class="text-[11px] px-2 py-0.5 rounded-full bg-white/15 text-white/90 font-medium tracking-wide border border-white/10">CAMPUS LOS OLIVOS</span>
                        </div>
                        <p class="text-sm font-medium text-slate-200 mt-1 flex items-center gap-1.5">
                            <span>Comedor Universitario</span>
                            <span class="text-uch-cyan">•</span>
                            <span class="text-slate-300">Pabellón C · 1er Piso</span>
                        </p>
                    </div>
                </div>

                <div class="mt-8 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-uch-amber text-uch-navy text-xs font-rubik font-bold tracking-wider shadow-sm uppercase">
                    <span class="w-2 h-2 rounded-full bg-uch-navy animate-pulse"></span>
                    #PENSAMOSDIFERENTE
                </div>
            </div>

            <div class="relative z-10 my-auto py-10 max-w-lg">
                <h1 class="font-rubik font-bold text-3xl sm:text-4xl xl:text-[42px] leading-[1.15] text-white tracking-tight">
                    Tu menú universitario,
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-uch-cyan to-uch-teal">rápido y sin colas</span>
                </h1>
                <p class="mt-4 text-base sm:text-lg text-slate-200/90 leading-relaxed">
                    Reserva tu menú de 3 tiempos, acumula pedidos y recógelo al instante en barra con tu código de alumno.
                </p>

                <div class="mt-8 space-y-3.5 hidden lg:block">
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-uch-teal/20 border border-uch-teal/60 flex items-center justify-center text-uch-teal font-bold text-xs shrink-0">
                            ✓
                        </div>
                        <span class="text-sm text-slate-100 font-medium">Arma tu menú del día en segundos (entrada, fondo y refresco).</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-uch-teal/20 border border-uch-teal/60 flex items-center justify-center text-uch-teal font-bold text-xs shrink-0">
                            ✓
                        </div>
                        <span class="text-sm text-slate-100 font-medium">Paga rápido con Yape, Plin o tarjeta bancaria.</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-uch-teal/20 border border-uch-teal/60 flex items-center justify-center text-uch-teal font-bold text-xs shrink-0">
                            ✓
                        </div>
                        <span class="text-sm text-slate-100 font-medium">Sigue en vivo el estado de tu bandeja en barra.</span>
                    </div>
                </div>

                <div class="mt-10 p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 max-w-sm flex items-center gap-3.5 hidden lg:flex">
                    <div class="w-3 h-3 rounded-full bg-emerald-400 ring-4 ring-emerald-400/20 animate-ping"></div>
                    <div>
                        <p class="text-xs uppercase tracking-wider text-slate-300 font-semibold">Atención en comedor hoy</p>
                        <p class="text-sm font-bold text-white">7:30 a. m. – 6:00 p. m. • Almuerzos desde las 12:00 m.</p>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-4 border-t border-white/15 flex items-center justify-between text-xs text-slate-300">
                <span>© {{ date('Y') }} Universidad de Ciencias y Humanidades</span>
                <div class="flex items-center gap-1.5">
                    <span class="w-2.5 h-1.5 rounded-sm bg-uch-cyan"></span>
                    <span class="w-2.5 h-1.5 rounded-sm bg-uch-teal"></span>
                    <span class="w-2.5 h-1.5 rounded-sm bg-uch-coral"></span>
                </div>
            </div>
        </section>

        <!-- Panel del formulario -->
        <section class="bg-white flex flex-col justify-between p-8 sm:p-12 lg:p-14 xl:p-20 overflow-y-auto">
            <div class="flex justify-between items-center text-xs text-uch-muted pb-4">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-uch-muted hover:text-uch-blue transition-colors font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                    </svg>
                    Volver al comedor
                </a>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="text-uch-muted font-medium">Sistema activo</span>
                </div>
            </div>

            <div class="w-full max-w-[420px] mx-auto my-auto py-6">
                <div class="mb-8">
                    <span class="inline-block text-xs font-bold text-uch-blue tracking-wider uppercase bg-blue-50 px-2.5 py-1 rounded-md mb-2.5 border border-blue-100">
                        Portal de acceso
                    </span>
                    <h2 class="font-rubik font-bold text-2xl sm:text-3xl text-uch-navy tracking-tight">
                        Bienvenido de vuelta
                    </h2>
                    <p class="mt-2 text-sm text-uch-muted leading-relaxed">
                        Ingresa con tu cuenta institucional UCH para gestionar tus pedidos y menús diarios.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wide mb-1.5">
                            Correo institucional
                        </label>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                </svg>
                            </div>
                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                   placeholder="ejemplo@uch.pe" required autofocus autocomplete="username"
                                   class="block w-full pl-11 pr-4 py-3 text-sm text-slate-900 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-uch-blue/30 focus:border-uch-blue transition-all placeholder:text-slate-400 font-medium">
                        </div>
                        <p class="mt-1 text-[11px] text-slate-400">Válido para estudiantes (@uch.pe) y docentes UCH.</p>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-[11px] text-uch-coral" />
                    </div>

                    <div x-data="{ mostrar: false }">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700 uppercase tracking-wide">
                                Contraseña
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-uch-blue hover:text-uch-navy hover:underline transition-colors">
                                    ¿Olvidaste tu contraseña?
                                </a>
                            @endif
                        </div>
                        <div class="relative rounded-xl shadow-sm">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                </svg>
                            </div>
                            <input id="password" name="password" :type="mostrar ? 'text' : 'password'" type="password"
                                   placeholder="Ingresa tu contraseña" required autocomplete="current-password"
                                   class="block w-full pl-11 pr-11 py-3 text-sm text-slate-900 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-uch-blue/30 focus:border-uch-blue transition-all font-mono">
                            <button type="button" @click="mostrar = !mostrar"
                                    :aria-label="mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña'"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 transition-colors">
                                <svg x-show="!mostrar" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                </svg>
                                <svg x-show="mostrar" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M3 3l18 18M10.6 10.6a3 3 0 004.24 4.24M9.9 4.24A10.6 10.6 0 0112 4c4.48 0 8.27 2.94 9.54 7-.4 1.28-1.1 2.46-2.04 3.46M6.6 6.6C3.8 8.4 2.46 10.94 2 12c1.27 4.06 5.06 7 9.54 7 1.66 0 3.23-.4 4.6-1.1" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-[11px] text-uch-coral" />
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label for="remember_me" class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input id="remember_me" name="remember" type="checkbox"
                                   class="w-4 h-4 rounded border-slate-300 accent-uch-blue text-uch-blue focus:ring-uch-blue focus:ring-offset-0 cursor-pointer">
                            <span class="text-xs sm:text-sm text-slate-600 font-medium">Mantener sesión iniciada</span>
                        </label>
                        <span class="text-[11px] text-slate-400 bg-slate-100 px-2 py-0.5 rounded">30 días</span>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full h-[46px] rounded-xl bg-uch-blue hover:bg-[#005596] active:bg-uch-navy text-white font-rubik font-semibold text-sm sm:text-base tracking-wide shadow-md hover:shadow-lg hover:shadow-blue-500/20 flex items-center justify-center gap-2 transition-all transform active:scale-[0.99]">
                            <span>Iniciar sesión</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M14 5l7 7m0 0l-7 7m7-7H3" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" />
                            </svg>
                        </button>
                    </div>

                    <div class="relative py-2 flex items-center justify-center">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-slate-200"></div>
                        </div>
                        <div class="relative bg-white px-3 text-xs text-slate-400 uppercase tracking-wider font-medium">
                            o accede con tu cuenta universitaria
                        </div>
                    </div>

                    <div>
                        <a href="{{ route('google.redirect') }}"
                           class="w-full h-[44px] rounded-xl bg-white hover:bg-slate-50 border border-slate-300 text-uch-navy font-rubik font-semibold text-sm flex items-center justify-center gap-3 shadow-sm hover:border-slate-400 active:scale-[0.99] transition-all">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.66v3.05h3.87c2.26-2.09 3.675-5.17 3.675-9.15z" fill="#4285F4" />
                                <path d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.87-3.05c-1.08.72-2.45 1.16-4.06 1.16-3.13 0-5.78-2.11-6.73-4.96H1.26v3.15C3.27 21.36 7.34 24 12 24z" fill="#34A853" />
                                <path d="M5.27 14.24c-.25-.72-.38-1.49-.38-2.24s.13-1.52.38-2.24V6.61H1.26C.46 8.21 0 10.05 0 12s.46 3.79 1.26 5.39l4.01-3.15z" fill="#FBBC05" />
                                <path d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.34 0 3.27 2.64 1.26 6.61l4.01 3.15c.95-2.85 3.6-4.96 6.73-4.96z" fill="#EA4335" />
                            </svg>
                            <span>Continuar con Google (@uch.pe)</span>
                        </a>
                    </div>
                </form>

                <div class="mt-8 text-center pt-2">
                    <p class="text-xs sm:text-sm text-slate-600">
                        ¿Aún no tienes cuenta?
                        <a href="{{ route('register') }}" class="font-bold text-uch-blue hover:text-uch-navy hover:underline transition-colors ml-1">
                            Regístrate aquí
                        </a>
                    </p>
                    <div class="mt-4 flex items-center justify-center gap-1.5 text-[11px] text-slate-400">
                        <span>Universidad de Ciencias y Humanidades</span>
                        <span>•</span>
                        <span>Campus Los Olivos</span>
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-slate-100 flex flex-wrap items-center justify-between text-xs text-slate-400 gap-2">
                <div class="flex items-center gap-4">
                    <a href="{{ url('/') }}" class="hover:text-slate-600 transition-colors">Términos de servicio</a>
                    <a href="{{ url('/') }}" class="hover:text-slate-600 transition-colors">Política de privacidad</a>
                    <a href="{{ url('/') }}" class="hover:text-slate-600 transition-colors">Ayuda comedor</a>
                </div>
                <div class="flex items-center gap-1.5 text-slate-500 font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-uch-teal"></span>
                    <span>Soporte TI: cafeteria@uch.pe</span>
                </div>
            </div>
        </section>
    </main>
</x-guest-layout>
