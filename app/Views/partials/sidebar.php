<?php $rutaActual = uri_string(); ?>
<div class="drawer-side z-20 print:hidden">
    <label for="sidebar-drawer" aria-label="cerrar menú" class="drawer-overlay"></label>
    <aside class="bg-neutral text-neutral-content w-64 min-h-full flex flex-col">
        <div class="p-5 text-xl font-bold border-b border-neutral-focus flex items-center gap-2">
            <span>🎓 Control Escolar</span>
        </div>

        <ul class="menu p-4 w-full flex-1 gap-1 text-sm">
            <?php //if (session('rol') === 'direccion'): ?>
                <li class="menu-title text-neutral-content/60">Administración</li>
                
                <li>
                    <a href="<?= site_url('direccion/panel') ?>" class="<?= $rutaActual === 'direccion/panel' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/escuela') ?>" class="<?= strpos($rutaActual, 'direccion/escuela') !== false ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Datos de la Escuela
                    </a>
                </li>

                 <li>
                    <a href="<?= site_url('direccion/usuarios') ?>" class="<?= strpos($rutaActual, 'direccion/usuarios') !== false ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                        Usuarios y Contraseñas
                    </a>
                </li>



                <li>
                    <a href="<?= site_url('direccion/alumnos/estadistica-edades') ?>" class="<?= $rutaActual === 'direccion/alumnos/estadistica-edades' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Estadística por edades
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/alumnos') ?>" class="<?= $rutaActual === 'direccion/alumnos' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        Búsqueda de alumnos
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/alumnos/por-grupo') ?>" class="<?= $rutaActual === 'direccion/alumnos/por-grupo' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Listas por Grupo
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/listas/generador') ?>" class="<?= $rutaActual === 'direccion/listas/generador' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                        Listas personalizadas
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/alumnos/libro-inscripcion') ?>" class="<?= $rutaActual === 'direccion/alumnos/libro-inscripcion' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Libro de inscripción
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/tutores') ?>" class="<?= $rutaActual === 'direccion/tutores' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                        </svg>
                        Directorio de Tutores
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/calificaciones') ?>" class="<?= $rutaActual === 'direccion/calificaciones' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                        </svg>
                        Calificaciones
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/calificaciones/control') ?>" class="<?= $rutaActual === 'direccion/calificaciones/control' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Control de Captura
                    </a>
                </li>

                
                <li>
                    <a href="<?= site_url('direccion/calificaciones/avance') ?>" class="<?= $rutaActual === 'direccion/calificaciones/avance' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Avance de Captura
                    </a>
                </li>



                <li class="menu-title text-neutral-content/60 mt-4">Procesos</li>

                <li>
                    <a href="<?= site_url('direccion/alumnos-base/nuevo') ?>" class="<?= $rutaActual === 'direccion/alumnos-base/nuevo' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Nueva Inscripción
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/alumnos-base') ?>" class="<?= $rutaActual === 'direccion/alumnos-base' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Alumnos autorizados
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/alumnos-base/por-grupo') ?>" class="<?= $rutaActual === 'direccion/alumnos-base/por-grupo' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                        Alumnos autorizados por grupo
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('direccion/alumnos-base/estadistica') ?>" class="<?= $rutaActual === 'direccion/alumnos-base/estadistica' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                        </svg>
                        Estadística de alumnos autorizados
                    </a>
                </li>

                                <li>
                    <a href="<?= site_url('direccion/docentes') ?>" class="<?= strpos($rutaActual, 'direccion/docentes') !== false ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        Plantilla Docente
                    </a>
                </li>


<!-- 
            <?php //elseif (session('rol') === 'docente'): ?>
                <li class="menu-title text-neutral-content/60 mt-4">Docencia</li>

                                <li>
                    <a href="<?= site_url('docentes/panel') ?>" class="<?= $rutaActual === 'docentes/panel' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Mi Panel
                    </a>
                </li>

                <li>
                    <a href="<?= site_url('docentes/calificaciones') ?>" class="<?= $rutaActual === 'docentes/calificaciones' ? 'active' : '' ?>">
                        <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Capturar Calificaciones
                    </a>
                </li>
            <?php //endif; ?>
        </ul>
            -->

         <!-- Pie del Sidebar: Usuario Activo y Cerrar Sesión -->
        <div class="p-4 border-t border-neutral-focus bg-neutral-focus/30 space-y-3">
            <div class="text-xs">
                <p class="font-bold text-neutral-content truncate"><?= esc(session()->get('direccion_nombre') ?? 'Dirección') ?></p>
                <p class="text-neutral-content/60 text-[11px]"><?= esc(session()->get('direccion_cargo') ?? 'Administrador') ?></p>
            </div>
            <a href="<?= site_url('direccion/logout') ?>" class="btn btn-sm btn-error btn-outline w-full gap-2">
                <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Cerrar Sesión
            </a>
        </div>
    </aside>
</div>
