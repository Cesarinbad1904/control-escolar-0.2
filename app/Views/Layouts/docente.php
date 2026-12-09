<!DOCTYPE html>
<html lang="es" data-theme="emerald"> <!-- emerald corporate winter cupcake pastel  dim nigth -->
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Portal Docentes') ?> | Control Escolar</title>

<script>
    // Aplica el tema guardado inmediatamente (cambia 'light' por 'corporate' o 'emerald' si usas otro tema claro)
    const temaGuardado = localStorage.getItem('tema_sistema') || 'light';
    document.documentElement.setAttribute('data-theme', temaGuardado);
</script>

    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">
</head>
<body class="bg-base-200/60 min-h-screen">

    <div class="drawer lg:drawer-open">
        <input id="drawer-docente" type="checkbox" class="drawer-toggle" />

        <!-- Contenido Principal -->
        <div class="drawer-content flex flex-col">

            <!-- Barra Superior (Navbar) -->
            <header class="navbar bg-base-100 border-b border-base-200 px-4 lg:px-6 sticky top-0 z-20 print:hidden">
                <div class="flex-none lg:hidden">
                    <label for="drawer-docente" aria-label="abrir menú" class="btn btn-square btn-ghost">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="inline-block w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </label>
                </div>

                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-base-content text-sm sm:text-base">Portal Docente</span>
                        <span class="badge badge-primary font-bold">
                            Grupo <?= esc(session()->get('docente_grado')) ?>° "<?= esc(session()->get('docente_grupo')) ?>"
                        </span>
                    </div>
                </div>

                <!-- Selector Modo Claro / Oscuro -->
                <label class="swap swap-rotate btn btn-ghost btn-circle btn-sm" title="Cambiar tema claro/oscuro">
                    <!-- Este checkbox controla el estado -->
                    <input type="checkbox" id="toggle_tema" onchange="cambiarTema(this)" />

                    <!-- Ícono Sol (Tema Claro) -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="swap-off w-5 h-5 text-warning">
                        <path d="M12 2.25a.75.75 0 0 1 .75.75v2.25a.75.75 0 0 1-1.5 0V3a.75.75 0 0 1 .75-.75ZM7.5 12a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM18.894 6.166a.75.75 0 0 0-1.06-1.06l-1.591 1.59a.75.75 0 1 0 1.06 1.061l1.591-1.59ZM21.75 12a.75.75 0 0 1-.75.75h-2.25a.75.75 0 0 1 0-1.5H21a.75.75 0 0 1 .75.75ZM17.834 18.894a.75.75 0 0 0 1.06-1.06l-1.59-1.591a.75.75 0 1 0-1.061 1.06l1.59 1.591ZM12 18a.75.75 0 0 1 .75.75V21a.75.75 0 0 1-1.5 0v-2.25A.75.75 0 0 1 12 18ZM7.758 17.303a.75.75 0 0 0-1.061-1.06l-1.591 1.59a.75.75 0 0 0 1.06 1.061l1.591-1.59ZM6 12a.75.75 0 0 1-.75.75H3a.75.75 0 0 1 0-1.5h2.25A.75.75 0 0 1 6 12ZM6.697 7.757a.75.75 0 0 0 1.06-1.06l-1.59-1.591a.75.75 0 0 0-1.061 1.06l1.59 1.591Z" />
                    </svg>

                    <!-- Ícono Luna (Tema Oscuro) -->
                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="swap-on w-5 h-5 text-info">
                        <path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 0 1 .162.819A8.97 8.97 0 0 0 9 6a9 9 0 0 0 9 9 8.97 8.97 0 0 0 3.463-.69.75.75 0 0 1 .981.98 10.503 10.503 0 0 1-9.694 6.46c-5.799 0-10.5-4.7-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 0 1 .818.162Z" clip-rule="evenodd" />
                    </svg>
                </label>

                <div class="flex-none gap-3">
                    <div class="hidden sm:block text-right">
                        <p class="text-xs font-bold text-base-content leading-tight"><?= esc(session()->get('docente_nombre')) ?></p>
                        <p class="text-[11px] text-base-content/60">Salón: <?= esc(session()->get('docente_salon') ?: 'N/A') ?></p>
                    </div>
                    <a href="<?= base_url('docentes/logout') ?>" class="btn btn-sm btn-outline btn-error gap-1.5" title="Cerrar sesión">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" />
                        </svg>
                        <span class="hidden md:inline">Salir</span>
                    </a>
                </div>
            </header>

            <!-- Área Dinámica de Vistas -->
            <main class="flex-1">
                <?= $this->renderSection('content') ?>
            </main>
        </div>

        <!-- Menú Lateral (Sidebar) -->
        <aside class="drawer-side z-30 print:hidden">
            <label for="drawer-docente" aria-label="cerrar menú" class="drawer-overlay"></label>
            <div class="menu p-4 w-64 min-h-full bg-neutral-800 border-r border-base-200 text-base-content flex flex-col justify-between">

                <div>
                    <!-- Identidad del Módulo -->
                    <div class="flex items-center gap-3 px-2 py-3 mb-4 border-b border-base-200">
                        <div class="p-2 bg-primary text-neutral-content rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-neutral-content leading-tight">Control Escolar</p>
                            <p class="text-xs text-neutral-content font-semibold">Espacio Docente</p>
                        </div>
                    </div>

                    <!-- Enlaces de Navegación -->
                    <ul class="bg-neutral-800 text-neutral-content space-y-1 font-medium text-sm">
                        <li>
                            <a href="<?= base_url('docentes/panel') ?>" class="<?= uri_string() === 'docentes/panel' ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                </svg>
                                Inicio / Mi Panel
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('docentes/mi-grupo') ?>" class="<?= uri_string() === 'docentes/mi-grupo' ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                                </svg>
                                Lista de Mi Grupo
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('docentes/listas') ?>" class="<?= uri_string() === 'docentes/listas' ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
                                </svg>
                                Generar listas
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('docentes/calificaciones') ?>" class="<?= strpos(uri_string(), 'docentes/calificaciones') !== false ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                </svg>
                                Captura de calificaciones
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('docentes/calificaciones/concentrado') ?>" class="<?= uri_string() === 'docentes/calificaciones/concentrado' ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.375 19.5h17.25m-17.25 0a1.125 1.125 0 0 1-1.125-1.125M3.375 19.5h7.5c.621 0 1.125-.504 1.125-1.125m-9.75 0V5.625m0 12.75v-1.5c0-.621.504-1.125 1.125-1.125m18.375 2.625V5.625m0 12.75c0 .621-.504 1.125-1.125 1.125m1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125m0 3.75h-7.5A1.125 1.125 0 0 1 12 18.375m9.75-12.75c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125m19.5 0v1.5c0 .621-.504 1.125-1.125 1.125M2.25 5.625v1.5c0 .621.504 1.125 1.125 1.125m0 0h17.25m-17.25 0h7.5c.621 0 1.125.504 1.125 1.125M3.375 8.25c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125m17.25-3.75h-7.5c-.621 0-1.125.504-1.125 1.125m8.625-1.125c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125M12 10.875v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 10.875c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125M13.125 12h7.5m-7.5 0c-.621 0-1.125.504-1.125 1.125M20.625 12c.621 0 1.125.504 1.125 1.125v1.5c0 .621-.504 1.125-1.125 1.125m-17.25 0h7.5M12 14.625v-1.5m0 1.5c0 .621-.504 1.125-1.125 1.125M12 14.625c0 .621.504 1.125 1.125 1.125m-2.25 0c.621 0 1.125.504 1.125 1.125m0 1.5v-1.5m0 0c0-.621.504-1.125 1.125-1.125m0 0h7.5" />
                                </svg>
                                Concentrado de calificaciones
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('docentes/archivos') ?>" class="<?= uri_string() === 'docentes/archivos' ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 1 0 0 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186 9.566-5.314m-9.566 7.5 9.566 5.314m0 0a2.25 2.25 0 1 0 3.935 2.186 2.25 2.25 0 0 0-3.935-2.186Zm0-12.814a2.25 2.25 0 1 0 3.933-2.185 2.25 2.25 0 0 0-3.933 2.185Z" />
                                </svg>
                                Compartir archivos con Dirección Escolar
                            </a>
                        </li>


                        <li>
                            <a href="<?= base_url('docentes/mi-perfil') ?>" class="<?= uri_string() === 'docentes/mi-perfil' ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                                Mis Datos / Contraseña
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Pie del Sidebar -->
                <div class="pt-4 border-t border-base-200 text-xs text-neutral-content/50 px-2">
                    <p>Grupo Asignado: <strong class="text-neutral-content"><?= esc(session()->get('docente_grado')) ?>° "<?= esc(session()->get('docente_grupo')) ?>"</strong></p>
                </div>
            </div>
        </aside>
    </div>

 <script>
    const TEMA_CLARO  = 'light'; // Puedes usar 'corporate' en Dirección y 'emerald' en Docentes
    const TEMA_OSCURO = 'dark';  // Otras opciones oscuras de DaisyUI: 'dim', 'night', 'dracula'

    // Sincronizar la posición del interruptor al cargar la página
    document.addEventListener('DOMContentLoaded', () => {
        const actual = localStorage.getItem('tema_sistema') || TEMA_CLARO;
        const chk = document.getElementById('toggle_tema');
        if (chk) {
            chk.checked = (actual === TEMA_OSCURO);
        }
    });

    function cambiarTema(checkbox) {
        const nuevoTema = checkbox.checked ? TEMA_OSCURO : TEMA_CLARO;
        document.documentElement.setAttribute('data-theme', nuevoTema);
        localStorage.setItem('tema_sistema', nuevoTema);
    }
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>