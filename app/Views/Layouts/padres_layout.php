<!DOCTYPE html>
<html lang="es" data-theme="emerald">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($titulo ?? 'Portal de Padres de Familia y Tutores') ?> | Control Escolar</title>

    <script>
        const temaGuardado = localStorage.getItem('tema_sistema') || 'light';
        document.documentElement.setAttribute('data-theme', temaGuardado);
    </script>

    <link href="<?= base_url('assets/css/app.css') ?>" rel="stylesheet">

    <!-- Agregar Parsley JS -->
<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/parsley.min.js') ?>"></script>
<script src="<?= base_url('assets/js/i18n/es.js') ?>"></script>
<link rel="stylesheet" href="<?= base_url('assets/js/parsley.css') ?>">

<script>
    window.Parsley.setLocale('es');
</script>

</head>
<body class="bg-base-200/60 min-h-screen">

    <div class="drawer lg:drawer-open">
        <input id="drawer-padres" type="checkbox" class="drawer-toggle" />

        <!-- Contenido Principal -->
        <div class="drawer-content flex flex-col">

            <!-- Barra Superior (Navbar) -->
            <header class="navbar bg-base-100 border-b border-base-200 px-4 lg:px-6 sticky top-0 z-20 print:hidden">
                <div class="flex-none lg:hidden">
                    <label for="drawer-padres" aria-label="abrir menú" class="btn btn-square btn-ghost">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="inline-block w-6 h-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </label>
                </div>

                <div class="flex-1">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-base-content text-sm sm:text-base">Portal de Padres de Familia y Tutores</span>
                        <span class="badge badge-primary badge-outline font-semibold">Acceso Público</span>
                    </div>
                </div>

                <!-- Selector Modo Claro / Oscuro -->
                <div class="flex-none gap-2">
                    <label class="swap swap-rotate btn btn-ghost btn-circle btn-sm" title="Cambiar tema claro/oscuro">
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
                </div>
            </header>

            <!-- Código para poder mostrar la variable de sesión flash success-->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success w-full text-center justify-center">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <!-- Código para poder mostrar la variable de sesión flash warning-->
            <?php if (session()->getFlashdata('error')): ?>
                <div role="alert" class="alert alert-error text-sm mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 shrink-0">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                </div>
            <?php endif; ?>

            <!-- Área Dinámica de Vistas -->
            <main class="flex-1 p-4 lg:p-6">
                <?= $this->renderSection('content') ?>
            </main>
        </div>

        <!-- Menú Lateral (Sidebar) -->
        <aside class="drawer-side z-30 print:hidden">
            <label for="drawer-padres" aria-label="cerrar menú" class="drawer-overlay"></label>
            <div class="menu p-4 w-64 min-h-full bg-neutral-800 border-r border-base-200 text-base-content flex flex-col justify-between">

                <div>
                    <!-- Identidad del Módulo -->
                    <div class="flex items-center gap-3 px-2 py-3 mb-4 border-b border-neutral-700">
                        <div class="p-2 bg-primary text-primary-content rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-6 w-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.7 50.7 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-neutral-content leading-tight">Control Escolar</p>
                            <p class="text-xs text-neutral-content/70 font-semibold">Espacio Tutores</p>
                        </div>
                    </div>

                    <!-- Enlaces de Navegación -->
                    <ul class="bg-neutral-800 text-neutral-content space-y-1 font-medium text-sm">

                        <li>
                            <a href="<?= base_url('inscripciones/registro') ?>" class="<?= strpos(uri_string(), 'inscripciones/registro') !== false ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>

                                Inscripciones y reinscripciones
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('consulta/calificaciones') ?>" class="<?= strpos(uri_string(), 'consulta/calificaciones') !== false ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                                </svg>
                                Consulta de Calificaciones
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('/') ?>" class="<?= strpos(uri_string(), '/') !== false ? 'active' : '' ?>">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-4 w-4 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                                </svg>

                                Regresar al portal principal
                            </a>
                        </li>

                        <!-- Aquí podrás agregar más opciones en el futuro -->
                        <li class="menu-title text-neutral-content/40 text-xs uppercase pt-4">
                            Próximamente
                        </li>
                        <li class="disabled opacity-50">
                            <a>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                </svg>
                                Avisos y Calendario
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Pie del Sidebar -->
                <div class="pt-4 border-t border-neutral-700 text-xs text-neutral-content/60 px-2 space-y-1">
                    <p>Consulta pública mediante <strong class="text-neutral-content">CURP</strong>.</p>
                    <p class="text-[11px]">Ciclo Escolar Vigente</p>
                </div>
            </div>
        </aside>
    </div>

    <script>
        const TEMA_CLARO  = 'light';
        const TEMA_OSCURO = 'dark';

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