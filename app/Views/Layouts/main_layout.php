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
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-6">
                <path d="M11.47 3.841a.75.75 0 0 1 1.06 0l8.69 8.69a.75.75 0 1 0 1.06-1.061l-8.689-8.69a2.25 2.25 0 0 0-3.182 0l-8.69 8.69a.75.75 0 1 0 1.061 1.06l8.69-8.689Z" />
                <path d="m12 5.432 8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 0 1-.75-.75v-4.5a.75.75 0 0 0-.75-.75h-3a.75.75 0 0 0-.75.75V21a.75.75 0 0 1-.75.75H5.625a1.875 1.875 0 0 1-1.875-1.875v-6.198a2.29 2.29 0 0 0 .091-.086L12 5.432Z" />
                </svg>
                    Inicio
                </a>

                <!-- Selector Modo Claro / Oscuro -->
                <label class="swap swap-rotate btn btn-ghost btn-circle btn-sm" title="Cambiar tema claro/oscuro">
                <!-- Este checkbox controla el estado -->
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