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
                        <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" class="inline-block w-6 h-6 stroke-current">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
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
                        <svg class="swap-off fill-current w-5 h-5 text-warning" xmlns="http://w3.org" viewBox="0 0 24 24">
                            <path d="M5.64,17l-.71.71a1,1,0,0,0,0,1.41,1,1,0,0,0,1.41,0l.71-.71A1,1,0,0,0,5.64,17ZM5,12a1,1,0,0,0-1-1H3a1,1,0,0,0,0,2H4A1,1,0,0,0,5,12Zm7-7a1,1,0,0,0,1-1V3a1,1,0,0,0-2,0V4A1,1,0,0,0,12,5ZM5.64,7.05a1,1,0,0,0,.7.29,1,1,0,0,0,.71-.29,1,1,0,0,0,0-1.41l-.71-.71A1,1,0,0,0,4.93,6.34Zm12,.29a1,1,0,0,0,.7-.29l.71-.71a1,1,0,1,0-1.41-1.41L17,5.64a1,1,0,0,0,0,1.41A1,1,0,0,0,17.66,7.34ZM21,11H20a1,1,0,0,0,0,2h1a1,1,0,0,0,0-2Zm-9,8a1,1,0,0,0-1,1v1a1,1,0,0,0,2,0V20A1,1,0,0,0,12,19ZM18.36,17A1,1,0,0,0,17,18.36l.71.71a1,1,0,0,0,1.41,0,1,1,0,0,0,0-1.41ZM12,6.5A5.5,5.5,0,1,0,17.5,12,5.51,5.51,0,0,0,12,6.5Zm0,9A3.5,3.5,0,1,1,15.5,12,3.5,3.5,0,0,1,12,15.5Z"/>
                        </svg>

                        <!-- Ícono Luna (Tema Oscuro) -->
                        <svg class="swap-on fill-current w-5 h-5 text-info" xmlns="http://w3.org" viewBox="0 0 24 24">
                            <path d="M21.64,13a1,1,0,0,0-1.05-.14,8.05,8.05,0,0,1-3.37.73A8.15,8.15,0,0,1,9.08,5.49a8.59,8.59,0,0,1,.25-2A1,1,0,0,0,8,2.36,10.14,10.14,0,1,0,22,14.05,1,1,0,0,0,21.64,13Zm-9.5,6.69A8.14,8.14,0,0,1,7.08,5.22v.27A10.15,10.15,0,0,0,17.22,15.63a9.79,9.79,0,0,0,2.1-.22A8.11,8.11,0,0,1,12.14,19.73Z"/>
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
                    <svg xmlns="http://w3.org" class="h-5 w-5 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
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
                            <svg xmlns="http://w3.org" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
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
                                <!-- Heroicon: pencil-square (outline) -->
                                <svg xmlns="http://w3.org" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                </svg>

                                Inscripciones y reinscripciones
                            </a>
                        </li>

                        <li>
                            <a href="<?= base_url('consulta/calificaciones') ?>" class="<?= strpos(uri_string(), 'consulta/calificaciones') !== false ? 'active' : '' ?>">
                                <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                </svg>
                                Consulta de Calificaciones
                            </a>
                        </li>


                        <li>
                            <a href="<?= base_url('/') ?>" class="<?= strpos(uri_string(), '/') !== false ? 'active' : '' ?>">
                              
                                <svg xmlns="http://w3.org" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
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
                                <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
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
