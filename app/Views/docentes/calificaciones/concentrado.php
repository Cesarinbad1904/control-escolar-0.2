<?= $this->extend('layouts/docente') ?>

<?= $this->section('content') ?>
<style>
@media print {
    @page { size: landscape; margin: 1cm; }
}
</style>

<div class="container mx-auto px-4 py-6 max-w-full">

    <!-- Encabezado y Acciones -->
    <div class="card bg-base-100 shadow-sm border border-base-200 mb-6 print:shadow-none print:border-none">
        <div class="card-body p-5 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h1 class="text-xl sm:text-2xl font-bold text-base-content">
                            Concentrado de calificaciones del ciclo escolar
                        </h1>
                        <span class="badge badge-primary font-bold">
                            Grupo <?= esc($grado) ?>° "<?= esc($grupo) ?>"
                        </span>
                        <?php if (!empty($escuela->ciclo_escolar)): ?>
                            <span class="badge badge-outline font-semibold text-xs"><?= esc($escuela->ciclo_escolar) ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="text-xs sm:text-sm text-base-content/70">
                        Docente: <strong><?= esc(session()->get('docente_nombre')) ?></strong>
                        <?php if (!empty($escuela->nombre)): ?>
                            • <?= esc($escuela->nombre) ?> (CCT: <?= esc($escuela->cct) ?>)
                        <?php endif; ?>
                    </p>
                </div>

                <!-- Botones -->
                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    <a href="<?= base_url('docentes/calificaciones') ?>" class="btn btn-outline btn-sm h-9 gap-1.5">
                        <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Ir a Captura
                    </a>

                    <button type="button" onclick="exportarConcentradoCSV()" class="btn btn-success text-white btn-sm h-9 gap-1.5">
                        <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Excel (CSV)
                    </button>

                    <button type="button" onclick="window.print()" class="btn btn-neutral btn-sm h-9 gap-1.5">
                        <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php if (empty($alumnos)): ?>
        <div class="alert alert-info shadow-sm">
            <span>No hay alumnos inscritos activos en tu grupo (<?= esc($grado) ?>° "<?= esc($grupo) ?>").</span>
        </div>
    <?php else: ?>

        <!-- Sábana de Concentrado Anual -->
        <div class="card bg-base-100 shadow-md border border-base-200 overflow-hidden print:shadow-none">
            <div class="card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table table-xs w-full border-collapse text-center">
                        <thead class="bg-base-200 text-base-content">
                            <!-- Fila 1 de Encabezados: Campos Formativos -->
                            <tr class="border-b border-base-300 text-[12px]">
                                <th rowspan="2" class="w-8 border-r border-base-300">#</th>
                                <th rowspan="2" class="text-left border-r border-base-300 min-w-[210px]">Nombre del Alumno</th>
                                <th colspan="4" class="border-r border-base-300 bg-info/10 text-info font-bold py-2">Lenguajes</th>
                                <th colspan="4" class="border-r border-base-300 bg-success/10 text-success font-bold py-2">Saberes y Pens. Científico</th>
                                <th colspan="4" class="border-r border-base-300 bg-warning/10 text-warning font-bold py-2">Ética, Nat. y Sociedades</th>
                                <th colspan="4" class="border-r border-base-300 bg-secondary/10 text-secondary font-bold py-2">De lo Humano y Comunitario</th>
                                <th rowspan="2" class="bg-primary/15 text-primary font-bold border-r border-base-300 px-2">Prom.<br>Final</th>
                                <th colspan="4" class="bg-base-300/60 font-bold py-2">Inasistencias</th>
                            </tr>
                            <!-- Fila 2 de Encabezados: Periodos I, II, III y Promedio -->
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

                        <tbody class="divide-y divide-base-200 text-base">
                            <?php $num = 1; ?>
                            <?php foreach ($alumnos as $al): ?>
                                <?php $nombreCompleto = trim("{$al->primer_apellido_alumno} {$al->segundo_apellido_alumno} {$al->nombre_alumno}"); ?>
                                <tr class="hover:bg-base-200/40 text-xs">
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

                        <!-- Pie de Tabla: Promedios Generales del Grupo -->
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

               <!-- Contenedor seguro para pasar los datos de PHP a JS sin marcar errores de sintaxis en el editor -->
        <div id="datos_concentrado_json" 
             class="hidden" 
             data-alumnos='<?= esc(json_encode($alumnos), 'attr') ?>'
             data-grado="<?= esc($grado) ?>"
             data-grupo="<?= esc($grupo) ?>">
        </div>

        <script>
            const contenedorDatos = document.getElementById('datos_concentrado_json');
            const concentradoData = JSON.parse(contenedorDatos.dataset.alumnos || '[]');
            const gradoGrupo      = contenedorDatos.dataset.grado || '';
            const grupoNombre     = contenedorDatos.dataset.grupo || '';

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
                link.setAttribute('download', `Concentrado_Anual_${gradoGrupo}${grupoNombre}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        </script>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>
