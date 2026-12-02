<header class="navbar bg-base-100 shadow-sm px-4 lg:px-6 sticky top-0 z-10">
    <div class="flex-none lg:hidden">
        <label for="sidebar-drawer" aria-label="abrir menú" class="btn btn-square btn-ghost">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="inline-block w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </label>
    </div>

    <div class="flex-1">
        <h1 class="text-lg font-bold text-base-content"><?= esc($titulo ?? 'Panel') ?></h1>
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
        <span class="badge badge-ghost hidden sm:inline-flex">
            <?= esc(session('nombre_usuario') ?? 'Dirección Escolar') ?>
        </span>
        <a href="<?= site_url('direccion/logout') ?>" class="btn btn-outline btn-error btn-sm">Salir</a>
    </div>
</header>
