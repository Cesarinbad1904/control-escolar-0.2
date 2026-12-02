<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zona de tutores</title>

<script>
    // Aplica el tema guardado inmediatamente (cambia 'light' por 'corporate' o 'emerald' si usas otro tema claro)
    const temaGuardado = localStorage.getItem('tema_sistema') || 'corporate';
    document.documentElement.setAttribute('data-theme', temaGuardado);
</script>

    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">

<!-- Agregar Parsley JS -->
<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/parsley.min.js') ?>"></script>
<script src="<?= base_url('assets/js/i18n/es.js') ?>"></script>
<link rel="stylesheet" href="<?= base_url('assets/js/parsley.css') ?>">

<script>
    window.Parsley.setLocale('es');
</script>

<script>
// Validador Parsley para campos de teléfono y CURP repetidos
    window.Parsley.addValidator('notequalto', {
        requirementType: 'string',
        validateString: function (value, requirement) {
            // Compara el valor actual con el valor del campo objetivo por su ID
            return value !== $(requirement).val();
        },
        messages: {
            es: 'El número debe ser diferente al número anterior.',
         }
    });
</script>
</head>

<body>

 <!-- Contenido Principal -->
        <div class="drawer-content flex flex-col">

            <div class="navbar bg-base-100 shadow-sm">
                <a href="<?= base_url('/') ?>" class="btn btn-info text-md">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    Inicio
                </a>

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

            </div>

            <!-- Código para poder mostrar la variable de sesión flash success-->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success w-full text-center justify-center">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <!-- Código para poder mostrar la variable de sesión flash warning-->
            <?php if (session()->getFlashdata('error')): ?>

                <div class="alert alert-error w-full text-center justify-center">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <section>
                <?= $this->renderSection('contenido') ?>
            </section>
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
</body>
</html>