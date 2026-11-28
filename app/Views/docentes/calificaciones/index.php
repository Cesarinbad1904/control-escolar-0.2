<?= $this->extend('layouts/docente') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-6 max-w-7xl">

    <!-- Alertas -->
    <?php if (session()->getFlashdata('success')): ?>
        <div role="alert" class="alert alert-success shadow-sm mb-6">
            <svg xmlns="http://w3.org" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session()->getFlashdata('success')) ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div role="alert" class="alert alert-error shadow-sm mb-6">
            <svg xmlns="http://w3.org" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- Encabezado y Selector de Periodo -->
    <div class="card bg-base-100 shadow-sm border border-base-200 mb-6">
        <div class="card-body p-5 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-bold text-base-content">Captura de Calificaciones</h1>
                        <span class="badge badge-primary font-bold">
                            Grupo <?= esc($grado) ?>° "<?= esc($grupo) ?>"
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-base-content/70 mt-1">
                        Selecciona el periodo de evaluación e ingresa calificaciones enteras del <strong>5 al 10</strong>.
                    </p>
                </div>

                <!-- Pestañas de Selección de Trimestre -->
                <div role="tablist" class="tabs tabs-boxed bg-base-200 p-1">
                    <?php for ($p = 1; $p <= 3; $p++): ?>
                        <a href="<?= base_url("docentes/calificaciones?periodo={$p}") ?>" 
                           role="tab" 
                           class="tab font-semibold text-xs sm:text-sm <?= $periodo === $p ? 'tab-active bg-primary text-primary-content' : '' ?>">
                            <?= $p ?>° Periodo
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    </div>

    <?php if (empty($alumnos)): ?>
        <div class="alert alert-info shadow-sm">
            <span>No hay alumnos inscritos activos en tu grupo (<?= esc($grado) ?>° "<?= esc($grupo) ?>").</span>
        </div>
    <?php else: ?>

        <!-- Formulario de Captura Masiva -->
        <form action="<?= base_url('docentes/calificaciones/guardar') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="periodo" value="<?= $periodo ?>">

            <div class="card bg-base-100 shadow-md border border-base-200 overflow-hidden">
                <div class="card-body p-0">
                    
                    <!-- Barra superior de la tabla -->
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 bg-base-200/50 border-b border-base-200">
                        <span class="text-sm font-bold text-primary uppercase tracking-wider">
                            Evaluación: <?= $periodo ?>° Periodo (Trimestre <?= $periodo ?>)
                        </span>
                        <button type="submit" class="btn btn-success text-white btn-sm gap-2">
                            <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Guardar Calificaciones
                        </button>
                    </div>

                    <!-- Tabla de Captura -->
                    <div class="overflow-x-auto">
                        <table class="table table-zebra table-sm w-full">
                            <thead class="bg-base-200 text-base-content text-xs">
                                <tr>
                                    <th class="w-10 text-center">#</th>
                                    <th>Alumno</th>
                                    <th class="text-center w-28 leading-tight">Lenguajes<br><span class="text-[10px] font-normal opacity-60">(<?= $periodo ?>01)</span></th>
                                    <th class="text-center w-28 leading-tight">Saberes y Pens.<br>Científico <span class="text-[10px] font-normal opacity-60">(<?= $periodo ?>02)</span></th>
                                    <th class="text-center w-28 leading-tight">Ética, Naturaleza<br>y Sociedades <span class="text-[10px] font-normal opacity-60">(<?= $periodo ?>03)</span></th>
                                    <th class="text-center w-28 leading-tight">De lo Humano y<br>lo Comunitario <span class="text-[10px] font-normal opacity-60">(<?= $periodo ?>04)</span></th>
                                    <th class="text-center w-24 bg-base-300/50">Promedio</th>
                                    <th class="text-center w-24">Inasistencias</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $num = 1; ?>
                                <?php foreach ($alumnos as $al): ?>
                                    <?php
                                        $nombreCompleto = trim("{$al->primer_apellido_alumno} {$al->segundo_apellido_alumno} {$al->nombre_alumno}");
                                        $promInicial = number_format(($al->c_101 + $al->c_102 + $al->c_103 + $al->c_104) / 4, 1);
                                    ?>
                                    <tr class="hover fila-calif">
                                        <td class="text-center font-medium text-base-content/60"><?= $num++ ?></td>
                                        <td class="font-semibold whitespace-nowrap text-xs sm:text-sm">
                                            <?= esc($nombreCompleto) ?>
                                        </td>

                                        <!-- Lenguajes -->
                                        <td class="text-center">
                                            <input type="number" 
                                                   name="notas[<?= $al->id_alumno ?>][c_101]" 
                                                   value="<?= (int) $al->c_101 ?>" 
                                                   min="5" max="10" step="1" required
                                                   oninput="recalcularPromedio(this)"
                                                   class="input input-bordered input-sm w-16 text-center font-bold input-nota <?= $al->c_101 == 5 ? 'text-error' : '' ?>" />
                                        </td>

                                        <!-- Saberes -->
                                        <td class="text-center">
                                            <input type="number" 
                                                   name="notas[<?= $al->id_alumno ?>][c_102]" 
                                                   value="<?= (int) $al->c_102 ?>" 
                                                   min="5" max="10" step="1" required
                                                   oninput="recalcularPromedio(this)"
                                                   class="input input-bordered input-sm w-16 text-center font-bold input-nota <?= $al->c_102 == 5 ? 'text-error' : '' ?>" />
                                        </td>

                                        <!-- Ética -->
                                        <td class="text-center">
                                            <input type="number" 
                                                   name="notas[<?= $al->id_alumno ?>][c_103]" 
                                                   value="<?= (int) $al->c_103 ?>" 
                                                   min="5" max="10" step="1" required
                                                   oninput="recalcularPromedio(this)"
                                                   class="input input-bordered input-sm w-16 text-center font-bold input-nota <?= $al->c_103 == 5 ? 'text-error' : '' ?>" />
                                        </td>

                                        <!-- De lo humano -->
                                        <td class="text-center">
                                            <input type="number" 
                                                   name="notas[<?= $al->id_alumno ?>][c_104]" 
                                                   value="<?= (int) $al->c_104 ?>" 
                                                   min="5" max="10" step="1" required
                                                   oninput="recalcularPromedio(this)"
                                                   class="input input-bordered input-sm w-16 text-center font-bold input-nota <?= $al->c_104 == 5 ? 'text-error' : '' ?>" />
                                        </td>

                                        <!-- Promedio calculado en vivo -->
                                        <td class="text-center bg-base-200/40 font-bold">
                                            <span class="badge badge-ghost font-mono font-bold celda-promedio">
                                                <?= $promInicial ?>
                                            </span>
                                        </td>

                                        <!-- Inasistencias -->
                                        <td class="text-center">
                                            <input type="number" 
                                                   name="notas[<?= $al->id_alumno ?>][inasistencias]" 
                                                   value="<?= (int) $al->inasistencias ?>" 
                                                   min="0" max="99" step="1" required
                                                   class="input input-bordered input-sm w-16 text-center" />
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pie del Formulario -->
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 bg-base-200/30 border-t border-base-200">
                        <span class="text-xs text-base-content/60">
                            * Asegúrate de presionar <strong>Guardar Calificaciones</strong> antes de cambiar de periodo.
                        </span>
                        <button type="submit" class="btn btn-success text-white gap-2 px-6">
                            <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Guardar Calificaciones
                        </button>
                    </div>

                </div>
            </div>
        </form>

    <?php endif; ?>
</div>

<script>
function recalcularPromedio(input) {
    // Resaltar en rojo si la nota es 5
    if (parseInt(input.value) === 5) {
        input.classList.add('text-error');
    } else {
        input.classList.remove('text-error');
    }

    const fila = input.closest('.fila-calif');
    const notas = fila.querySelectorAll('.input-nota');
    let suma = 0;

    notas.forEach(n => {
        const val = parseFloat(n.value);
        if (!isNaN(val)) {
            suma += val;
        }
    });

    const promedio = (suma / notas.length).toFixed(1);
    fila.querySelector('.celda-promedio').textContent = promedio;
}
</script>
<?= $this->endSection() ?>
