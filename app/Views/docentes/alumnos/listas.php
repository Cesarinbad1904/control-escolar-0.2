<?= $this->extend('layouts/docente') ?>

<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-6 max-w-7xl">
    <!-- Encabezado oficial visible solo al imprimir -->
    <div class="hidden print:block mb-4 border-b-2 border-black pb-2">
        <div class="text-center font-bold text-base uppercase"><?= esc($escuela->nombre ?? 'ESCUELA') ?></div>
        <div class="flex justify-between text-xs mt-1">
            <span><strong>CCT:</strong> <?= esc($escuela->cct ?? '') ?> · <strong>Ciclo:</strong> <?= esc($escuela->ciclo_escolar ?? '') ?></span>
            <span><strong>Grado y Grupo:</strong> <?= esc($grado) ?>° "<?= esc($grupo) ?>"</span>
            <span><strong>Docente:</strong> <?= esc(session('docente_nombre')) ?></span>
        </div>
    </div>

    <!-- Panel Superior de Configuración (Oculto al imprimir) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6 print:hidden">

        <!-- Tarjeta 1: Formato de Nombres (Alumno / Tutor) -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-5">
                <div class="flex justify-between items-center border-b border-base-200 pb-3">
                    <h2 class="card-title text-sm font-bold text-primary uppercase tracking-wider">
                        1. Formato de Nombres
                    </h2>
                    <!-- Pestañas Alumno / Tutor -->
                    <div role="tablist" class="tabs tabs-boxed tabs-xs bg-base-200">
                        <button type="button" role="tab" id="tab_alumno" onclick="cambiarTabFormato('alumno')" class="tab tab-active font-semibold">Alumno</button>
                        <button type="button" role="tab" id="tab_tutor" onclick="cambiarTabFormato('tutor')" class="tab font-semibold">Tutor</button>
                    </div>
                </div>

                <div class="bg-base-200/60 px-3 py-1.5 rounded-lg text-xs mt-2">
                    Configurando formato para: <strong id="lbl_configurando" class="text-primary uppercase">ALUMNO</strong>
                </div>

                <div class="space-y-3 mt-2 text-xs">
                    <!-- Presentación en tabla -->
                    <div>
                        <span class="font-semibold block mb-1 text-base-content/80">Presentación en tabla:</span>
                        <div class="flex flex-col gap-1.5">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="presentacion" value="una_columna" class="radio radio-primary radio-xs" onchange="actualizarConfig(this)" checked />
                                <span>En una sola columna (Nombre completo)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="presentacion" value="tres_columnas" class="radio radio-primary radio-xs" onchange="actualizarConfig(this)" />
                                <span>Separado en 3 columnas (Paterno | Materno | Nombre)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Capitalización -->
                    <div>
                        <span class="font-semibold block mb-1 text-base-content/80">Capitalización:</span>
                        <div class="flex flex-col gap-1.5">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="capitalizacion" value="mayusculas" class="radio radio-primary radio-xs" onchange="actualizarConfig(this)" checked />
                                <span>TODO EN MAYÚSCULAS</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="capitalizacion" value="capitalizado" class="radio radio-primary radio-xs" onchange="actualizarConfig(this)" />
                                <span>Mayúsculas con Iniciales en Mayúscula (Ej. Pérez López Juan)</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="capitalizacion" value="minusculas" class="radio radio-primary radio-xs" onchange="actualizarConfig(this)" />
                                <span>todo en minúsculas</span>
                            </label>
                        </div>
                    </div>

                    <!-- Orden y Separador (solo aplican cuando es en 1 columna) -->
                    <div id="grupo_una_columna" class="space-y-3 pt-1 border-t border-base-200">
                        <div>
                            <span class="font-semibold block mb-1 text-base-content/80">Orden de aparición:</span>
                            <div class="flex flex-col gap-1.5">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="orden" value="apellidos_primero" class="radio radio-primary radio-xs" onchange="actualizarConfig(this)" checked />
                                    <span>Apellidos primero (Paterno Materno Nombre)</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="orden" value="nombre_primero" class="radio radio-primary radio-xs" onchange="actualizarConfig(this)" />
                                    <span>Nombre primero (Nombre Paterno Materno)</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="font-semibold block mb-1 text-base-content/80">Símbolo separador:</label>
                            <select id="sel_separador" onchange="actualizarConfig(this)" class="select select-bordered select-xs w-full">
                                <option value=" ">Espacio normal (Ej: PÉREZ LÓPEZ JUAN)</option>
                                <option value="*">Asterisco (Ej: PÉREZ*LÓPEZ*JUAN)</option>
                                <option value=", ">Coma (Ej: PÉREZ, LÓPEZ, JUAN)</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Columnas a Incluir en la Lista -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-5">
                <div class="flex justify-between items-center border-b border-base-200 pb-3">
                    <h2 class="card-title text-sm font-bold text-primary uppercase tracking-wider">
                        2. Columnas a Incluir en la Lista
                    </h2>
                    <span class="text-[11px] text-base-content/60">Marca o desmarca las casillas</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-3 text-xs">
                    <!-- Grupo: Datos del Alumno y Tutor -->
                    <div class="space-y-2.5">
                        <span class="font-bold text-base-content/70 uppercase tracking-wider block border-b border-base-200 pb-1">
                            Datos y Contacto
                        </span>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="col_curp" onchange="renderizarTabla()" class="checkbox checkbox-primary checkbox-xs" checked />
                            <span>CURP del Alumno</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="col_tutor" onchange="renderizarTabla()" class="checkbox checkbox-primary checkbox-xs" />
                            <span>Nombre del Tutor</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="col_contacto" onchange="renderizarTabla()" class="checkbox checkbox-primary checkbox-xs" />
                            <span>Contacto (Teléfonos)</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="col_domicilio" onchange="renderizarTabla()" class="checkbox checkbox-primary checkbox-xs" />
                            <span>Domicilio Completo</span>
                        </label>
                    </div>

                    <!-- Grupo: Para Impresión -->
                    <div class="space-y-2.5">
                        <span class="font-bold text-base-content/70 uppercase tracking-wider block border-b border-base-200 pb-1">
                            Para Impresión
                        </span>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="col_firma" onchange="renderizarTabla()" class="checkbox checkbox-primary checkbox-xs" />
                            <span>Columna de Firma</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="col_observaciones" onchange="renderizarTabla()" class="checkbox checkbox-primary checkbox-xs" />
                            <span>Observaciones</span>
                        </label>

                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" id="col_asistencia" onchange="renderizarTabla()" class="checkbox checkbox-primary checkbox-xs" />
                            <span>5 Casillas (L - M - M - J - V)</span>
                        </label>
                    </div>
                </div>

                <div class="alert bg-base-200/70 text-[11px] py-2 px-3 mt-auto rounded-lg">
                    <span>💡 El formato de nombres que elijas en la tarjeta izquierda se aplicará también al exportar a <strong>Excel (CSV)</strong> o al <strong>Copiar Nombres</strong>.</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Tarjeta Inferior: Vista Previa y Botones de Exportación -->
    <div class="card bg-base-100 shadow-sm border border-base-200 print:shadow-none print:border-none">
        <div class="card-body p-5 print:p-0">
            
            <!-- Encabezado y Botones -->
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-3 mb-4 print:hidden">
                <div>
                    <h3 class="text-lg font-bold text-base-content">
                        Lista de Grupo: <?= esc($grado) ?>° "<?= esc($grupo) ?>"
                    </h3>
                    <p class="text-xs text-base-content/60">Total de alumnos activos: <strong><?= count($alumnos) ?></strong></p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="copiarNombres()" class="btn btn-outline btn-sm gap-1.5">
                        📋 Copiar Nombres (<span id="btn_copy_target">Alumnos</span>)
                    </button>
                    <button type="button" onclick="exportarCSV()" class="btn btn-success btn-sm text-white gap-1.5">
                        📊 Excel (CSV)
                    </button>
                    <button type="button" onclick="window.print()" class="btn btn-neutral btn-sm gap-1.5">
                        🖨️ Imprimir
                    </button>
                </div>
            </div>

            <!-- Notificación rápida al copiar -->
            <div id="toast_copiado" class="toast toast-end toast-bottom hidden z-50 print:hidden">
                <div class="alert alert-success text-white text-xs py-2 px-4 shadow-lg">
                    <span>✓ Nombres copiados al portapapeles</span>
                </div>
            </div>

            <!-- Tabla Dinámica -->
            <div class="overflow-x-auto border border-base-200 rounded-xl print:rounded-none print:border-black">
                <table id="tabla_dinamica" class="table table-xs sm:table-sm">
                    <thead id="tabla_head" class="bg-base-200/80 text-base-content text-xs uppercase print:bg-gray-200 print:text-black">
                        <!-- Se genera por JS -->
                    </thead>
                    <tbody id="tabla_body" class="divide-y divide-base-200 text-xs sm:text-sm print:divide-black">
                        <!-- Se genera por JS -->
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Datos enviados desde PHP de forma segura
const alumnosData = <?= json_encode($alumnos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

let tabActual = 'alumno';

// Estado independiente para Alumno y Tutor
const config = {
    alumno: {
        presentacion: 'una_columna',
        capitalizacion: 'mayusculas',
        orden: 'apellidos_primero',
        separador: ' '
    },
    tutor: {
        presentacion: 'una_columna',
        capitalizacion: 'mayusculas',
        orden: 'apellidos_primero',
        separador: ' '
    }
};

function cambiarTabFormato(tipo) {
    tabActual = tipo;
    document.getElementById('tab_alumno').classList.toggle('tab-active', tipo === 'alumno');
    document.getElementById('tab_tutor').classList.toggle('tab-active', tipo === 'tutor');
    document.getElementById('lbl_configurando').textContent = tipo.toUpperCase();
    document.getElementById('btn_copy_target').textContent = tipo === 'alumno' ? 'Alumnos' : 'Tutores';

    if (tipo === 'tutor') {
        document.getElementById('col_tutor').checked = true;
    }

    const c = config[tabActual];
    document.querySelector(`input[name="presentacion"][value="${c.presentacion}"]`).checked = true;
    document.querySelector(`input[name="capitalizacion"][value="${c.capitalizacion}"]`).checked = true;
    document.querySelector(`input[name="orden"][value="${c.orden}"]`).checked = true;
    document.getElementById('sel_separador').value = c.separador;

    document.getElementById('grupo_una_columna').classList.toggle('opacity-40', c.presentacion === 'tres_columnas');
    document.getElementById('grupo_una_columna').classList.toggle('pointer-events-none', c.presentacion === 'tres_columnas');

    renderizarTabla();
}

function actualizarConfig(el) {
    const c = config[tabActual];
    if (el.name === 'presentacion') c.presentacion = el.value;
    if (el.name === 'capitalizacion') c.capitalizacion = el.value;
    if (el.name === 'orden') c.orden = el.value;
    if (el.id === 'sel_separador') c.separador = el.value;

    document.getElementById('grupo_una_columna').classList.toggle('opacity-40', c.presentacion === 'tres_columnas');
    document.getElementById('grupo_una_columna').classList.toggle('pointer-events-none', c.presentacion === 'tres_columnas');

    renderizarTabla();
}

function aplicarCapitalizacion(texto, modo) {
    if (!texto) return '';
    const limpio = texto.trim();
    if (modo === 'mayusculas') return limpio.toLocaleUpperCase('es-MX');
    if (modo === 'minusculas') return limpio.toLocaleLowerCase('es-MX');
    if (modo === 'capitalizado') {
        return limpio.toLocaleLowerCase('es-MX').replace(/(?:^|\s)\S/g, l => l.toLocaleUpperCase('es-MX'));
    }
    return limpio;
}

function formatearPersona(paterno, materno, nombre, cfg) {
    const p = aplicarCapitalizacion(paterno, cfg.capitalizacion);
    const m = aplicarCapitalizacion(materno, cfg.capitalizacion);
    const n = aplicarCapitalizacion(nombre, cfg.capitalizacion);

    if (cfg.presentacion === 'tres_columnas') {
        return [p, m, n];
    }

    const partes = cfg.orden === 'apellidos_primero' ? [p, m, n] : [n, p, m];
    return [partes.filter(Boolean).join(cfg.separador)];
}

function renderizarTabla() {
    const thead = document.getElementById('tabla_head');
    const tbody = document.getElementById('tabla_body');

    const verCurp    = document.getElementById('col_curp').checked;
    const verTutor   = document.getElementById('col_tutor').checked;
    const verContact = document.getElementById('col_contacto').checked;
    const verDomic   = document.getElementById('col_domicilio').checked;
    const verFirma   = document.getElementById('col_firma').checked;
    const verObs     = document.getElementById('col_observaciones').checked;
    const verAsist   = document.getElementById('col_asistencia').checked;

    // 1. Construir Encabezados
    let colsHead = ['<th class="w-10 text-center border-r border-base-300">#</th>'];

    if (config.alumno.presentacion === 'tres_columnas') {
        colsHead.push('<th class="border-r border-base-300">Apellido Paterno</th>');
        colsHead.push('<th class="border-r border-base-300">Apellido Materno</th>');
        colsHead.push('<th class="border-r border-base-300">Nombre(s)</th>');
    } else {
        colsHead.push('<th class="border-r border-base-300">Nombre del Alumno</th>');
    }

    if (verCurp)    colsHead.push('<th class="border-r border-base-300">CURP</th>');

    if (verTutor) {
        if (config.tutor.presentacion === 'tres_columnas') {
            colsHead.push('<th class="border-r border-base-300">Tutor Ap. Paterno</th>');
            colsHead.push('<th class="border-r border-base-300">Tutor Ap. Materno</th>');
            colsHead.push('<th class="border-r border-base-300">Tutor Nombre(s)</th>');
        } else {
            colsHead.push('<th class="border-r border-base-300">Nombre del Tutor</th>');
        }
    }

    if (verContact) colsHead.push('<th class="border-r border-base-300">Contacto</th>');
    if (verDomic)   colsHead.push('<th class="border-r border-base-300">Domicilio</th>');
    if (verFirma)   colsHead.push('<th class="w-32 text-center border-r border-base-300">Firma</th>');
    if (verObs)     colsHead.push('<th class="w-40 text-center border-r border-base-300">Observaciones</th>');
    if (verAsist) {
        ['L', 'M', 'M', 'J', 'V'].forEach(dia => {
            colsHead.push(`<th class="w-8 text-center border-r border-base-300">${dia}</th>`);
        });
    }

    thead.innerHTML = `<tr>${colsHead.join('')}</tr>`;

    // 2. Construir Filas
    if (!alumnosData || alumnosData.length === 0) {
        tbody.innerHTML = `<tr><td colspan="15" class="text-center py-6 text-base-content/60">No hay alumnos activos en este grupo.</td></tr>`;
        return;
    }

    tbody.innerHTML = alumnosData.map((al, idx) => {
        let celdas = [`<td class="text-center font-bold text-base-content/70 border-r border-base-200 tabular-nums">${idx + 1}</td>`];

        // Alumno
        const partesAlumno = formatearPersona(al.primer_apellido_alumno, al.segundo_apellido_alumno, al.nombre_alumno, config.alumno);
        partesAlumno.forEach(txt => {
            celdas.push(`<td class="font-medium border-r border-base-200">${escapeHtml(txt)}</td>`);
        });

        // CURP
        if (verCurp) {
            celdas.push(`<td class="font-mono text-xs border-r border-base-200">${escapeHtml(al.curp || '')}</td>`);
        }

        // Tutor
        if (verTutor) {
            const partesTutor = formatearPersona(al.primer_apellido_tutor, al.segundo_apellido_tutor, al.nombre_tutor, config.tutor);
            partesTutor.forEach(txt => {
                celdas.push(`<td class="border-r border-base-200 text-xs">${escapeHtml(txt || 'Sin registro')}</td>`);
            });
        }

        // Contacto
        if (verContact) {
            const tels = [al.telefono_1, al.telefono_emer ? `Emer: ${al.telefono_emer}` : ''].filter(Boolean).join(' · ');
            celdas.push(`<td class="text-xs border-r border-base-200 tabular-nums">${escapeHtml(tels)}</td>`);
        }

        // Domicilio
        if (verDomic) {
            const dir = [al.calle_num_dom, al.colonia_dom, al.localidad_dom, al.cp ? `CP ${al.cp}` : ''].filter(Boolean).join(', ');
            celdas.push(`<td class="text-xs border-r border-base-200">${escapeHtml(dir)}</td>`);
        }

        // Firma
        if (verFirma) {
            celdas.push(`<td class="border-r border-base-200 h-8"></td>`);
        }

               // Observaciones
        if (verObs) {
            celdas.push(`<td class="border-r border-base-200"></td>`);
        }

        // 5 Casillas L-M-M-J-V
        if (verAsist) {
            for (let i = 0; i < 5; i++) {
                celdas.push(`<td class="border-r border-base-200"></td>`);
            }
        }

        return `<tr class="hover">${celdas.join('')}</tr>`;
    }).join('');
}

function escapeHtml(str) {
    return String(str).replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[m]));
}

function copiarNombres() {
    const lista = alumnosData.map(al => {
        if (tabActual === 'alumno') {
            return formatearPersona(al.primer_apellido_alumno, al.segundo_apellido_alumno, al.nombre_alumno, config.alumno).join('\t');
        } else {
            return formatearPersona(al.primer_apellido_tutor, al.segundo_apellido_tutor, al.nombre_tutor, config.tutor).join('\t');
        }
    }).join('\n');

    navigator.clipboard.writeText(lista).then(() => {
        const toast = document.getElementById('toast_copiado');
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 2500);
    });
}

function exportarCSV() {
    const tabla = document.getElementById('tabla_dinamica');
    const filas = Array.from(tabla.querySelectorAll('tr'));
    const csv = filas.map(tr => {
        const celdas = Array.from(tr.querySelectorAll('th, td'));
        return celdas.map(td => `"${td.innerText.replace(/"/g, '""').trim()}"`).join(',');
    }).join('\n');

    const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `Lista_${<?= json_encode($grado . '_' . $grupo) ?>}.csv`;
    link.click();
    URL.revokeObjectURL(url);
}

// Renderizado inicial al cargar la vista
document.addEventListener('DOMContentLoaded', renderizarTabla);
</script>
<?= $this->endSection() ?>


