<?= $this->extend('layouts/padres_layout') ?>

<?= $this->section('content') ?>
<?php
$colorNota = fn($nota) => ((float)$nota < 6) ? 'text-error font-semibold' : 'text-base-content font-medium';
?>

<div class="max-w-5xl mx-auto space-y-6">
    
    <!-- Barra superior de acciones -->
    <div class="flex flex-wrap justify-between items-center gap-3 print:hidden">
        <a href="<?= base_url('consulta/calificaciones') ?>" class="btn btn-ghost btn-sm gap-2">
            ← Realizar otra consulta
        </a>
        <button onclick="window.print()" class="btn btn-outline btn-primary btn-sm">
            Imprimir Boleta
        </button>
    </div>

    <!-- Tarjeta Principal -->
    <div class="card bg-base-100 shadow-xl border border-base-300 print:shadow-none print:border-none">
        <div class="card-body p-5 md:p-8">
            
            <!-- Encabezado Datos del Alumno -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-base-300 pb-4 mb-6 gap-4">
                <div>
                    <span class="badge badge-primary badge-outline mb-2">Evaluación Ciclo Escolar</span>
                    <h2 class="text-xl md:text-2xl font-bold uppercase">
                        <?= esc($alumno['primer_apellido_alumno'] . ' ' . $alumno['segundo_apellido_alumno'] . ' ' . $alumno['nombre_alumno']) ?>
                    </h2>
                    <p class="text-sm font-mono text-base-content/70 mt-1">
                        CURP: <span class="font-semibold text-base-content"><?= esc($alumno['curp']) ?></span>
                    </p>
                </div>

                <div class="stats stats-horizontal shadow-sm border border-base-200 bg-base-200/40">
                    <div class="stat py-2 px-4">
                        <div class="stat-title text-xs">Grado</div>
                        <div class="stat-value text-lg text-primary"><?= esc($alumno['grado']) ?>°</div>
                    </div>
                    <div class="stat py-2 px-4">
                        <div class="stat-title text-xs">Grupo</div>
                        <div class="stat-value text-lg text-primary"><?= esc($alumno['grupo']) ?></div>
                    </div>
                    <?php if ($alumno['mov_f'] === 'B'): ?>
                        <div class="stat py-2 px-4">
                            <div class="stat-title text-xs">Estatus</div>
                            <div class="stat-value text-sm text-error">BAJA</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tabla de Calificaciones -->
            <div class="overflow-x-auto rounded-lg border border-base-300">
                <table class="table table-xs md:table-sm text-center w-full border-collapse">
                    <thead>
                        <tr class="text-xs md:text-sm">
                            <th colspan="4" class="bg-sky-100 text-sky-700 font-bold border-r border-base-300 py-3">
                                Lenguajes
                            </th>
                            <th colspan="4" class="bg-emerald-100 text-emerald-700 font-bold border-r border-base-300 py-3">
                                Saberes y Pens. Científico
                            </th>
                            <th colspan="4" class="bg-amber-100 text-amber-700 font-bold border-r border-base-300 py-3">
                                Ética, Nat. y Sociedades
                            </th>
                            <th colspan="4" class="bg-pink-100 text-pink-700 font-bold border-r border-base-300 py-3">
                                De lo Humano y Comunitario
                            </th>
                            <th rowspan="2" class="bg-indigo-100 text-indigo-900 font-bold align-middle px-3">
                                Prom.<br>Final
                            </th>
                        </tr>
                        <tr class="bg-base-200/70 text-base-content font-bold border-b border-base-300">
                            <th>I</th><th>II</th><th>III</th><th class="bg-base-200 border-r border-base-300">Pr</th>
                            <th>I</th><th>II</th><th>III</th><th class="bg-base-200 border-r border-base-300">Pr</th>
                            <th>I</th><th>II</th><th>III</th><th class="bg-base-200 border-r border-base-300">Pr</th>
                            <th>I</th><th>II</th><th>III</th><th class="bg-base-200 border-r border-base-300">Pr</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="text-sm md:text-base hover:bg-base-200/30">
                            <td class="<?= $colorNota($alumno['asig_101']) ?>"><?= esc($alumno['asig_101']) ?></td>
                            <td class="<?= $colorNota($alumno['asig_201']) ?>"><?= esc($alumno['asig_201']) ?></td>
                            <td class="<?= $colorNota($alumno['asig_301']) ?>"><?= esc($alumno['asig_301']) ?></td>
                            <td class="bg-base-200/40 border-r border-base-300 <?= $colorNota($promedios['lenguajes']) ?>">
                                <?= number_format($promedios['lenguajes'], 1) ?>
                            </td>

                            <td class="<?= $colorNota($alumno['asig_102']) ?>"><?= esc($alumno['asig_102']) ?></td>
                            <td class="<?= $colorNota($alumno['asig_202']) ?>"><?= esc($alumno['asig_202']) ?></td>
                            <td class="<?= $colorNota($alumno['asig_302']) ?>"><?= esc($alumno['asig_302']) ?></td>
                            <td class="bg-base-200/40 border-r border-base-300 <?= $colorNota($promedios['saberes']) ?>">
                                <?= number_format($promedios['saberes'], 1) ?>
                            </td>

                            <td class="<?= $colorNota($alumno['asig_103']) ?>"><?= esc($alumno['asig_103']) ?></td>
                            <td class="<?= $colorNota($alumno['asig_203']) ?>"><?= esc($alumno['asig_203']) ?></td>
                            <td class="<?= $colorNota($alumno['asig_303']) ?>"><?= esc($alumno['asig_303']) ?></td>
                            <td class="bg-base-200/40 border-r border-base-300 <?= $colorNota($promedios['etica']) ?>">
                                <?= number_format($promedios['etica'], 1) ?>
                            </td>

                            <td class="<?= $colorNota($alumno['asig_104']) ?>"><?= esc($alumno['asig_104']) ?></td>
                            <td class="<?= $colorNota($alumno['asig_204']) ?>"><?= esc($alumno['asig_204']) ?></td>
                            <td class="<?= $colorNota($alumno['asig_304']) ?>"><?= esc($alumno['asig_304']) ?></td>
                            <td class="bg-base-200/40 border-r border-base-300 <?= $colorNota($promedios['humano']) ?>">
                                <?= number_format($promedios['humano'], 1) ?>
                            </td>

                            <td class="bg-indigo-50/70 font-bold text-indigo-900">
                                <?= number_format($promedios['final'], 1) ?>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Resumen de Inasistencias -->
            <div class="mt-6 flex flex-col sm:flex-row justify-between items-center gap-4 bg-base-200/50 p-4 rounded-lg border border-base-300">
                <span class="text-sm font-semibold text-base-content/80">Registro de Inasistencias por Trimestre:</span>
                <div class="flex gap-4 text-sm">
                    <div class="badge badge-neutral badge-outline py-3 px-3">
                        Periodo I: <strong class="ml-1"><?= esc($alumno['inasistencias_1']) ?></strong>
                    </div>
                    <div class="badge badge-neutral badge-outline py-3 px-3">
                        Periodo II: <strong class="ml-1"><?= esc($alumno['inasistencias_2']) ?></strong>
                    </div>
                    <div class="badge badge-neutral badge-outline py-3 px-3">
                        Periodo III: <strong class="ml-1"><?= esc($alumno['inasistencias_3']) ?></strong>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>
