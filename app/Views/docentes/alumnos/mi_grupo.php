<?= $this->extend('layouts/docente') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-6 max-w-7xl">

    <!-- Encabezado y Controles (Ocultos parcialmente al imprimir) -->
    <div class="card bg-base-100 shadow-sm border border-base-200 mb-6 print:shadow-none print:border-none">
        <div class="card-body p-5 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-bold text-base-content">
                            Grupo <?= esc($grado) ?>° "<?= esc($grupo) ?>"
                        </h1>
                        <span class="badge badge-primary badge-outline font-semibold">
                            <?= esc($escuela->ciclo_escolar ?? 'Ciclo Actual') ?>
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-base-content/70 mt-1">
                        Docente: <strong><?= esc(session()->get('docente_nombre')) ?></strong>
                        • Total: <strong><?= count($alumnos) ?></strong> alumnos (<?= $totalMujeres ?> Mujeres, <?= $totalHombres ?> Hombres)
                    </p>
                </div>

                <!-- Botones de Acción -->
                <div class="flex flex-wrap items-center gap-2 print:hidden">
                    <!-- Selector de Modo (Directorio vs Asistencia) -->
                    <div role="tablist" class="tabs tabs-boxed bg-base-200">
                        <button type="button" role="tab" id="btn_tab_directorio" class="tab tab-active font-semibold text-xs sm:text-sm" onclick="cambiarVista('directorio')">
                            Directorio
                        </button>
                        <button type="button" role="tab" id="btn_tab_asistencia" class="tab font-semibold text-xs sm:text-sm" onclick="cambiarVista('asistencia')">
                            Lista Asistencia
                        </button>
                    </div>

                    <button type="button" onclick="exportarGrupoCSV()" class="btn btn-success text-white btn-sm h-9 gap-1.5" title="Descargar directorio en CSV para Excel">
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

            <!-- Buscador rápido en tiempo real -->
            <div class="mt-4 print:hidden" id="contenedor_buscador">
                <label class="input input-bordered input-sm h-10 flex items-center gap-2 max-w-md">
                    <svg xmlns="http://w3.org" viewBox="0 0 16 16" fill="currentColor" class="w-4 h-4 opacity-60">
                        <path fill-rule="evenodd" d="M9.965 11.026a5 5 0 1 1 1.06-1.06l2.755 2.754a.75.75 0 1 1-1.06 1.06l-2.755-2.754ZM10.5 7a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" clip-rule="evenodd" />
                    </svg>
                    <input type="text" id="filtro_alumno" class="grow" placeholder="Filtrar alumno por nombre o CURP..." oninput="filtrarTabla()" />
                </label>
            </div>
        </div>
    </div>

    <?php if (empty($alumnos)): ?>
        <div class="alert alert-info shadow-sm">
            <span>Aún no hay alumnos inscritos activos asignados a tu grupo (<?= esc($grado) ?>° "<?= esc($grupo) ?>").</span>
        </div>
    <?php else: ?>

        <!-- MODO 1: DIRECTORIO DE CONTACTO Y SALUD -->
        <div id="vista_directorio" class="card bg-base-100 shadow-sm border border-base-200 overflow-hidden print:shadow-none">
            <div class="card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table table-zebra table-sm w-full" id="tabla_directorio">
                        <thead class="bg-base-200 text-base-content">
                            <tr>
                                <th class="w-10 text-center">#</th>
                                <th>Alumno (Apellidos y Nombre)</th>
                                <th>CURP</th>
                                <th class="text-center">Sexo</th>
                                <th>Edad</th>
                                <th>Tutor Principal</th>
                                <th>Teléfonos Contacto</th>
                                <th>Alertas Médicas</th>
                                <th class="text-center print:hidden">Hermanos</th>
                                <th class="text-center print:hidden">Expediente</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $num = 1; ?>
                            <?php foreach ($alumnos as $al): ?>
                                <?php
                                    $nombreAlumno = trim("{$al->primer_apellido_alumno} {$al->segundo_apellido_alumno} {$al->nombre_alumno}");
                                    $nombreTutor  = trim("{$al->nombre_tutor} {$al->primer_apellido_tutor} {$al->segundo_apellido_tutor}");
                                    $tieneAlergiaMed = (!empty($al->alergia_medicamento) && strtoupper($al->alergia_medicamento) !== 'NO');
                                    $tieneAlergiaAli = (!empty($al->alergia_alimento) && strtoupper($al->alergia_alimento) !== 'NO');

                                    
                                ?>
                                <tr class="hover fila-alumno" data-busqueda="<?= esc(mb_strtolower($nombreAlumno . ' ' . $al->curp)) ?>">
                                    <td class="text-center font-medium text-base-content/60"><?= $num++ ?></td>
                                    <td class="font-semibold whitespace-nowrap"><?= esc($nombreAlumno) ?></td>
                                    <td class="font-mono text-xs"><?= esc($al->curp) ?></td>
                                    <td class="text-center">
                                        <?php if ($al->sexo_alumno === 'MUJER'): ?>
                                            <span class="badge badge-accent badge-outline badge-xs font-semibold">MUJER</span>
                                        <?php else: ?>
                                            <span class="badge badge-info badge-outline badge-xs font-semibold">HOMBRE</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="font-mono text-center text-sm"><?= esc($al->edad) ?></td>
                                    <td class="text-xs">
                                        <p class="font-medium"><?= esc($nombreTutor ?: 'No registrado') ?></p>
                                        <?php if (!empty($al->parentesco_tutor)): ?>
                                            <span class="text-[11px] text-base-content/60"><?= esc($al->parentesco_tutor) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-xs font-mono">
                                        <div>Pri: <strong><?= esc($al->telefono_1) ?></strong></div>
                                        <?php if (!empty($al->telefono_emer)): ?>
                                            <div class="text-error">Eme: <strong><?= esc($al->telefono_emer) ?></strong></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-xs">
                                        <span class="badge badge-ghost badge-xs font-bold">Sangre: <?= esc($al->tipo_sangre ?: 'NR') ?></span>
                                        <?php if ($tieneAlergiaMed): ?>
                                            <div class="text-error text-[11px] mt-0.5">Med: <?= esc($al->alergia_medicamento) ?></div>
                                        <?php endif; ?>
                                        <?php if ($tieneAlergiaAli): ?>
                                            <div class="text-warning text-[11px] mt-0.5">Ali: <?= esc($al->alergia_alimento) ?></div>
                                        <?php endif; ?>
                                    </td>

                                                                        <!-- Columna Hermanos -->
                                    <td class="text-center print:hidden">
                                        <?php if (!empty($al->hermanos)): ?>
                                            <button 
                                                type="button"
                                                onclick='verHermanosModal(<?= json_encode($nombreAlumno, JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= json_encode(trim("{$al->nombre_tutor} {$al->primer_apellido_tutor} {$al->segundo_apellido_tutor}"), JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= json_encode($al->hermanos, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                                class="btn btn-xs btn-accent text-white gap-1"
                                                title="Ver hermanos inscritos en la escuela">
                                                <svg xmlns="http://w3.org" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                                </svg>
                                                <?= count($al->hermanos) ?>
                                            </button>
                                        <?php else: ?>
                                            <span class="text-xs text-base-content/40">No</span>
                                        <?php endif; ?>
                                    </td>


                                    <td class="text-center print:hidden">
                                        <a href="<?= base_url('docentes/mi-grupo/ver/' . $al->id_alumno) ?>" 
                                           class="btn btn-xs btn-outline btn-success gap-1"
                                           title="Ver ficha completa del alumno">
                                            <svg xmlns="http://w3.org" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Ver ficha
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

               <!-- MODO 2: LISTA DE ASISTENCIA SEMANAL (Ideal para impresión) -->
        <div id="vista_asistencia" class="hidden card bg-base-100 shadow-sm border border-base-200 overflow-hidden print:shadow-none">
            <div class="card-body p-0">
                <div class="overflow-x-auto">
                    <table class="table table-sm w-full border-collapse">
                        <thead class="bg-base-200 text-base-content text-xs">
                            <tr class="border-b border-base-300">
                                <th class="w-10 text-center border-r border-base-300">#</th>
                                <th class="border-r border-base-300">Nombre del Alumno</th>
                                <?php for ($s = 1; $s <= 4; $s++): ?>
                                    <th colspan="5" class="text-center border-r border-base-300 bg-base-200/60">Semana <?= $s ?></th>
                                <?php endfor; ?>
                            </tr>
                            <tr class="border-b border-base-300 text-[11px]">
                                <th class="border-r border-base-300"></th>
                                <th class="border-r border-base-300"></th>
                                <?php for ($s = 1; $s <= 4; $s++): ?>
                                    <th class="text-center w-6 border-r border-base-200">L</th>
                                    <th class="text-center w-6 border-r border-base-200">M</th>
                                    <th class="text-center w-6 border-r border-base-200">M</th>
                                    <th class="text-center w-6 border-r border-base-200">J</th>
                                    <th class="text-center w-6 border-r border-base-300">V</th>
                                <?php endfor; ?>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-base-200 text-xs">
                            <?php $num = 1; ?>
                            <?php foreach ($alumnos as $al): ?>
                                <?php $nombreAlumno = trim("{$al->primer_apellido_alumno} {$al->segundo_apellido_alumno} {$al->nombre_alumno}"); ?>
                                <tr>
                                    <td class="text-center font-medium border-r border-base-300 py-1.5"><?= $num++ ?></td>
                                    <td class="font-medium whitespace-nowrap border-r border-base-300 py-1.5"><?= esc($nombreAlumno) ?></td>
                                    <?php for ($d = 1; $d <= 20; $d++): ?>
                                        <td class="border-r <?= ($d % 5 === 0) ? 'border-base-300' : 'border-base-200' ?>"></td>
                                    <?php endfor; ?>
                                    
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    <?php endif; ?>
</div>



<!-- Modal de Hermanos Inscritos -->
<dialog id="modal_hermanos" class="modal">
    <div class="modal-box">
        <div class="flex items-center gap-2 text-accent mb-2">
            <svg xmlns="http://w3.org" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <h3 class="font-bold text-lg text-base-content">Hermanos en la Escuela</h3>
        </div>

        <div class="bg-base-200/60 p-3 rounded-lg text-xs space-y-1 mb-4 border border-base-300">
            <p><span class="text-base-content/60">Alumno:</span> <strong id="mh_alumno" class="text-base-content"></strong></p>
            <p><span class="text-base-content/60">Tutor en común:</span> <strong id="mh_tutor" class="text-primary"></strong></p>
        </div>

        <div class="overflow-x-auto">
            <table class="table table-sm w-full border border-base-200">
                <thead class="bg-base-200 text-base-content">
                    <tr>
                        <th>Nombre del Hermano(a)</th>
                        <th class="text-center">Grado y Grupo</th>
                    </tr>
                </thead>
                <tbody id="mh_lista_hermanos"></tbody>
            </table>
        </div>

        <div class="modal-action">
            <button type="button" class="btn btn-sm btn-neutral" onclick="modal_hermanos.close()">Cerrar</button>
        </div>
    </div>
    <form method="dialog" class="modal-backdrop">
        <button>cerrar</button>
    </form>
</dialog>

<script>
function verHermanosModal(nombreAlumno, nombreTutor, hermanos) {
    document.getElementById('mh_alumno').textContent = nombreAlumno;
    document.getElementById('mh_tutor').textContent  = nombreTutor || 'No especificado';

    const tbody = document.getElementById('mh_lista_hermanos');
    tbody.innerHTML = '';

    hermanos.forEach(h => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="font-medium">${h.nombre}</td>
            <td class="text-center">
                <span class="badge badge-primary badge-outline font-bold">${h.grado}° "${h.grupo}"</span>
            </td>
        `;
        tbody.appendChild(tr);
    });

    document.getElementById('modal_hermanos').showModal();
}
</script>

<script>
function cambiarVista(modo) {
    const dir = document.getElementById('vista_directorio');
    const asi = document.getElementById('vista_asistencia');
    const bus = document.getElementById('contenedor_buscador');
    const btnDir = document.getElementById('btn_tab_directorio');
    const btnAsi = document.getElementById('btn_tab_asistencia');

    if (modo === 'asistencia') {
        dir.classList.add('hidden');
        bus.classList.add('hidden');
        asi.classList.remove('hidden');
        btnAsi.classList.add('tab-active');
        btnDir.classList.remove('tab-active');
    } else {
        asi.classList.add('hidden');
        dir.classList.remove('hidden');
        bus.classList.remove('hidden');
        btnDir.classList.add('tab-active');
        btnAsi.classList.remove('tab-active');
    }
}

function filtrarTabla() {
    const texto = document.getElementById('filtro_alumno').value.toLowerCase().trim();
    const filas = document.querySelectorAll('.fila-alumno');

    filas.forEach(fila => {
        const contenido = fila.getAttribute('data-busqueda');
        fila.style.display = contenido.includes(texto) ? '' : 'none';
    });
}


const alumnosGrupoData = <?= json_encode($alumnos ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const gradoGrupo = "<?= esc($grado, 'js') ?>";
const grupoNombre = "<?= esc($grupo, 'js') ?>";

function exportarGrupoCSV() {
    if (!alumnosGrupoData.length) return;

    const escCsv = val => `"${String(val ?? '').replace(/"/g, '""')}"`;

    const headers = [
        '#',
        'Primer Apellido',
        'Segundo Apellido',
        'Nombre(s)',
        'CURP',
        'Sexo',
        'Edad',
        'Tutor Principal',
        'Parentesco',
        'Teléfono Principal',
        'Teléfono Emergencia',
        'Tipo de Sangre',
        'Alergia Medicamentos',
        'Alergia Alimentos'
    ];

    const filas = [headers.map(h => escCsv(h)).join(',')];

    alumnosGrupoData.forEach((al, idx) => {
        const tutorCompleto = [al.nombre_tutor, al.primer_apellido_tutor, al.segundo_apellido_tutor]
            .filter(Boolean)
            .join(' ');

        const fila = [
            idx + 1,
            escCsv(al.primer_apellido_alumno),
            escCsv(al.segundo_apellido_alumno),
            escCsv(al.nombre_alumno),
            escCsv(al.curp),
            escCsv(al.sexo_alumno),
            escCsv(al.edad),
            escCsv(tutorCompleto),
            escCsv(al.parentesco_tutor),
            escCsv(al.telefono_1),
            escCsv(al.telefono_emer),
            escCsv(al.tipo_sangre || 'NR'),
            escCsv(al.alergia_medicamento || 'NO'),
            escCsv(al.alergia_alimento || 'NO')
        ];

        filas.push(fila.join(','));
    });

    // BOM UTF-8 (\uFEFF) para evitar caracteres raros con acentos y Ñ en Excel
    const csvContent = "\uFEFF" + filas.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);

    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', `Directorio_Grupo_${gradoGrupo}${grupoNombre}.csv`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

</script>
<?= $this->endSection() ?>
