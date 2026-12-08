<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<?php
helper('grupos');
$grupoTexto = ($grupo === GRUPO_SIN_ASIGNAR) ? 'Sin asignar' : $grupo;
?>

<style>
@media print {
    @page { size: landscape; margin: 1cm; }
}
</style>

<div class="container mx-auto px-4 py-6 max-w-full">

    <!-- Título Superior -->
    <div class="border-b border-base-300 pb-4 mb-6 print:hidden">
        <h1 class="text-2xl font-bold text-base-content">Concentrado de Calificaciones por Grupo</h1>
        <p class="text-sm text-base-content/70">Consulta de evaluaciones trimestrales y promedios finales por salón</p>
    </div>

    <!-- Tarjeta de Filtros de Búsqueda (Oculta al imprimir) -->
    <div class="card bg-base-100 shadow-sm border border-base-200 mb-6 print:hidden">
        <div class="card-body p-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-primary mb-3">Filtros de Búsqueda</h2>
            
            <form action="<?= base_url('direccion/calificaciones') ?>" method="get" class="flex flex-wrap items-end gap-4">
                <div class="form-control w-full sm:w-52">
                    <label class="label pt-0" for="grado">
                        <span class="label-text text-xs font-semibold">Grado</span>
                    </label>
                    <select id="grado" name="grado" class="select select-bordered select-sm h-10 w-full" required>
                        <option value="" disabled <?= empty($grado) ? 'selected' : '' ?>>Selecciona grado...</option>
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>" <?= (string) $grado === (string) $g ? 'selected' : '' ?>><?= $g ?>° Grado</option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-control w-full sm:w-52">
                    <label class="label pt-0" for="grupo">
                        <span class="label-text text-xs font-semibold">Grupo</span>
                    </label>
                    <select id="grupo" name="grupo" class="select select-bordered select-sm h-10 w-full" required>
                        <option value="" disabled <?= empty($grupo) ? 'selected' : '' ?>>Selecciona grupo...</option>
                        <?php foreach (($gruposDisponibles ?? letras_grupo_escuela()) as $grp): ?>
                            <?php
                                $grpNorm = normalizar_grupo($grp);
                                $etiqueta = ($grpNorm === GRUPO_SIN_ASIGNAR) ? 'Sin asignar' : "Grupo {$grpNorm}";
                            ?>
                            <option value="<?= esc($grpNorm) ?>" <?= $grupo === $grpNorm ? 'selected' : '' ?>>
                                <?= esc($etiqueta) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-sm h-10 px-6 gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Consultar Calificaciones
                </button>
            </form>
        </div>
    </div>

    <?php if (!$busquedaRealizada): ?>
        <!-- Estado Inicial -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body items-center text-center py-16">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 text-base-content/30 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h3 class="font-bold text-lg">Selecciona un Grado y Grupo</h3>
                <p class="text-sm text-base-content/60 max-w-md">
                    Elige el salón en los filtros superiores para visualizar las calificaciones trimestrales y promedios finales.
                </p>
            </div>
        </div>

    <?php elseif (empty($alumnos)): ?>
        <!-- Sin alumnos -->
        <div class="alert alert-warning shadow-sm">
            <span>
                No se encontraron alumnos inscritos activos en
                <strong><?= esc($grado) ?>° <?= esc($grupo === GRUPO_SIN_ASIGNAR ? 'Sin asignar' : '"' . $grupoTexto . '"') ?></strong>.
            </span>
        </div>

    <?php else: ?>

        <!-- Cabecera del Grupo y Botones de Acción -->
        <div class="card bg-base-100 shadow-sm border border-base-200 mb-4 print:shadow-none print:border-none">
            <div class="card-body p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h2 class="text-lg sm:text-xl font-bold text-base-content">
                            Concentrado Anual:
                            <span class="text-primary"><?= esc($grado) ?>° <?= esc($grupo === GRUPO_SIN_ASIGNAR ? 'Sin asignar' : '"' . $grupoTexto . '"') ?></span>
                        </h2>
                        <?php if (!empty($escuela->ciclo_escolar)): ?>
                            <span class="badge badge-outline font-semibold text-xs"><?= esc($escuela->ciclo_escolar) ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs sm:text-sm text-base-content/70">
                        Docente Titular: 
                        <strong><?= esc($docenteTitular->nombre ?? 'Sin docente asignado') ?></strong>
                        <?php if (!empty($docenteTitular->salon)): ?>
                            • Salón: <strong><?= esc($docenteTitular->salon) ?></strong>
                        <?php endif; ?>
                        • Total alumnos: <strong><?= count($alumnos) ?></strong>
                    </p>
                </div>

                <!-- Botones Exportar e Imprimir -->
                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    <button type="button" onclick="exportarConcentradoCSV()" class="btn btn-success text-white btn-sm h-9 gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Excel (CSV)
                    </button>

                    <button type="button" onclick="window.print()" class="btn btn-neutral btn-sm h-9 gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Imprimir
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabla Sábana de Calificaciones -->
        <div class="card bg-base-100 shadow-md border border-base-200 overflow-hidden print:shadow-none">
            <div class="card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table table-xs w-full border-collapse text-center">
                        <thead class="bg-base-200 text-base-content">
                            <tr class="border-b border-base-300 text-[11px]">
                                <th rowspan="2" class="w-8 border-r border-base-300">#</th>
                                <th rowspan="2" class="text-left border-r border-base-300 min-w-[210px]">Nombre del Alumno</th>
                                <th colspan="4" class="border-r border-base-300 bg-info/10 text-info font-bold py-2">Lenguajes</th>
                                <th colspan="4" class="border-r border-base-300 bg-success/10 text-success font-bold py-2">Saberes y Pens. Científico</th>
                                <th colspan="4" class="border-r border-base-300 bg-warning/10 text-warning font-bold py-2">Ética, Nat. y Sociedades</th>
                                <th colspan="4" class="border-r border-base-300 bg-secondary/10 text-secondary font-bold py-2">De lo Humano y Comunitario</th>
                                <th rowspan="2" class="bg-primary/15 text-primary font-bold border-r border-base-300 px-2">Prom.<br>Final</th>
                                <th colspan="4" class="bg-base-300/60 font-bold py-2">Inasistencias</th>
                            </tr>
                            <tr class="border-b-2 border-base-300 text-[10px] bg-base-200/70">
                                <?php for ($m = 1; $m <= 4; $m++): ?>
                                    <th class="w-7 border-r border-base-200">I</th>
                                    <th class="w-7 border-r border-base-200">II</th>
                                    <th class="w-7 border-r border-base-200">III</th>
                                    <th class="w-9 border-r border-base-300 bg-base-300/40 font-bold">Pr</th>
                                <?php endfor; ?>
                                <th class="w-7 border-r border-base-200">I</th>
                                <th class="w-7 border-r border-base-200">II</th>
                                <th class="w-7 border-r border-base-200">III</th>
                                <th class="w-9 font-bold bg-base-300/40">Tot</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-base-200 text-xs">
                            <?php $num = 1; ?>
                            <?php foreach ($alumnos as $al): ?>
                                <?php $nombreCompleto = trim("{$al->primer_apellido_alumno} {$al->segundo_apellido_alumno} {$al->nombre_alumno}"); ?>
                                <tr class="hover:bg-base-200/40">
                                    <td class="font-medium text-base-content/60 border-r border-base-300"><?= $num++ ?></td>
                                    <td class="text-left font-medium whitespace-nowrap border-r border-base-300"><?= esc($nombreCompleto) ?></td>

                                    <!-- Lenguajes (101) -->
                                    <td class="border-r border-base-200 <?= $al->asig_101 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_101 ?></td>
                                    <td class="border-r border-base-200 <?= $al->asig_201 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_201 ?></td>
                                    <td class="border-r border-base-200 <?= $al->asig_301 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_301 ?></td>
                                    <td class="border-r border-base-300 bg-base-200/50 font-bold <?= $al->prom_101 < 6 ? 'text-error' : '' ?>"><?= number_format($al->prom_101, 1) ?></td>

                                    <!-- Saberes (102) -->
                                    <td class="border-r border-base-200 <?= $al->asig_102 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_102 ?></td>
                                    <td class="border-r border-base-200 <?= $al->asig_202 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_202 ?></td>
                                    <td class="border-r border-base-200 <?= $al->asig_302 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_302 ?></td>
                                    <td class="border-r border-base-300 bg-base-200/50 font-bold <?= $al->prom_102 < 6 ? 'text-error' : '' ?>"><?= number_format($al->prom_102, 1) ?></td>

                                    <!-- Ética (103) -->
                                    <td class="border-r border-base-200 <?= $al->asig_103 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_103 ?></td>
                                    <td class="border-r border-base-200 <?= $al->asig_203 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_203 ?></td>
                                    <td class="border-r border-base-200 <?= $al->asig_303 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_303 ?></td>
                                    <td class="border-r border-base-300 bg-base-200/50 font-bold <?= $al->prom_103 < 6 ? 'text-error' : '' ?>"><?= number_format($al->prom_103, 1) ?></td>

                                    <!-- De lo Humano (104) -->
                                    <td class="border-r border-base-200 <?= $al->asig_104 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_104 ?></td>
                                    <td class="border-r border-base-200 <?= $al->asig_204 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_204 ?></td>
                                    <td class="border-r border-base-200 <?= $al->asig_304 == 5 ? 'text-error font-bold' : '' ?>"><?= $al->asig_304 ?></td>
                                    <td class="border-r border-base-300 bg-base-200/50 font-bold <?= $al->prom_104 < 6 ? 'text-error' : '' ?>"><?= number_format($al->prom_104, 1) ?></td>

                                    <!-- Promedio Final -->
                                    <td class="border-r border-base-300 bg-primary/10 font-bold text-primary">
                                        <?= number_format($al->prom_final, 1) ?>
                                    </td>

                                    <!-- Inasistencias -->
                                    <td class="border-r border-base-200 text-base-content/70"><?= $al->inasistencias_1 ?></td>
                                    <td class="border-r border-base-200 text-base-content/70"><?= $al->inasistencias_2 ?></td>
                                    <td class="border-r border-base-200 text-base-content/70"><?= $al->inasistencias_3 ?></td>
                                    <td class="font-bold bg-base-200/50"><?= $al->total_inasist ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                        <tfoot class="bg-base-200/90 border-t-2 border-base-300 font-bold text-xs">
                            <tr>
                                <td colspan="2" class="text-right pr-3 py-2.5 uppercase tracking-wider border-r border-base-300">
                                    Promedio del Grupo
                                </td>
                                <td colspan="3" class="border-r border-base-200"></td>
                                <td class="border-r border-base-300 bg-base-300/60"><?= number_format($promediosGrupo['101'], 1) ?></td>

                                <td colspan="3" class="border-r border-base-200"></td>
                                <td class="border-r border-base-300 bg-base-300/60"><?= number_format($promediosGrupo['102'], 1) ?></td>

                                <td colspan="3" class="border-r border-base-200"></td>
                                <td class="border-r border-base-300 bg-base-300/60"><?= number_format($promediosGrupo['103'], 1) ?></td>

                                <td colspan="3" class="border-r border-base-200"></td>
                                <td class="border-r border-base-300 bg-base-300/60"><?= number_format($promediosGrupo['104'], 1) ?></td>

                                <td class="bg-primary text-primary-content border-r border-base-300">
                                    <?= number_format($promediosGrupo['final'], 1) ?>
                                </td>

                                <td colspan="3" class="border-r border-base-200"></td>
                                <td class="bg-base-300/60"><?= $promediosGrupo['inasist'] ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <script>
            const concentradoData = <?= json_encode($alumnos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
            const gradoGrupo = "<?= esc($grado, 'js') ?>";
            const grupoArchivo = "<?= esc(str_replace(' ', '_', $grupoTexto), 'js') ?>";

            function exportarConcentradoCSV() {
                const escCsv = val => `"${String(val ?? '').replace(/"/g, '""')}"`;

                const headers = [
                    '#', 'Primer Apellido', 'Segundo Apellido', 'Nombre(s)', 'CURP',
                    'Lenguajes I', 'Lenguajes II', 'Lenguajes III', 'Prom Lenguajes',
                    'Saberes I', 'Saberes II', 'Saberes III', 'Prom Saberes',
                    'Etica I', 'Etica II', 'Etica III', 'Prom Etica',
                    'Humano I', 'Humano II', 'Humano III', 'Prom Humano',
                    'Promedio Final',
                    'Inasist I', 'Inasist II', 'Inasist III', 'Total Inasistencias'
                ];

                const filas = [headers.map(h => escCsv(h)).join(',')];

                concentradoData.forEach((al, idx) => {
                    const fila = [
                        idx + 1,
                        escCsv(al.primer_apellido_alumno),
                        escCsv(al.segundo_apellido_alumno),
                        escCsv(al.nombre_alumno),
                        escCsv(al.curp),
                        al.asig_101, al.asig_201, al.asig_301, al.prom_101,
                        al.asig_102, al.asig_202, al.asig_302, al.prom_102,
                        al.asig_103, al.asig_203, al.asig_303, al.prom_103,
                        al.asig_104, al.asig_204, al.asig_304, al.prom_104,
                        al.prom_final,
                        al.inasistencias_1, al.inasistencias_2, al.inasistencias_3, al.total_inasist
                    ];
                    filas.push(fila.join(','));
                });

                const csvContent = "\uFEFF" + filas.join('\n');
                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', `Concentrado_Calificaciones_${gradoGrupo}${grupoArchivo}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        </script>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>