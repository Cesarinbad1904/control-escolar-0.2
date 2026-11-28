<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
<div class="container mx-auto px-4 py-6 max-w-6xl space-y-6">

    <!-- Encabezado -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-base-300 pb-4">
        <div>
            <h1 class="text-2xl font-bold text-base-content">Control de Captura de Calificaciones</h1>
            <p class="text-sm text-base-content/70">Habilita o cierra los trimestres de evaluación para los docentes y gestiona prórrogas individuales</p>
        </div>
        <a href="<?= base_url('direccion/calificaciones') ?>" class="btn btn-outline btn-sm gap-2">
            Ver Concentrado de Calificaciones
        </a>
    </div>

    <!-- Alertas -->
    <?php if (session()->getFlashdata('success')): ?>
        <div role="alert" class="alert alert-success shadow-sm">
            <svg xmlns="http://w3.org" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session()->getFlashdata('success')) ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div role="alert" class="alert alert-error shadow-sm">
            <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
    <?php endif; ?>

    <!-- SECCIÓN 1: CONTROL GLOBAL POR TRIMESTRE (ESCUELA) -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-base-200 pb-3 mb-4">
                <div>
                    <h2 class="card-title text-base text-primary">1. Apertura Global por Trimestre (Toda la Escuela)</h2>
                    <p class="text-xs text-base-content/60">Aplica a todos los docentes cuyo permiso individual esté en modo <strong>Global</strong>.</p>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="setTodosToggles(true)" class="btn btn-xs btn-outline btn-success">Abrir Todos</button>
                    <button type="button" onclick="setTodosToggles(false)" class="btn btn-xs btn-outline btn-error">Cerrar Todos</button>
                </div>
            </div>

            <form action="<?= base_url('direccion/calificaciones/guardar-global') ?>" method="post">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <?php
                        $periodos = [
                            1 => ['titulo' => '1° Periodo (Trimestre 1)', 'campo' => 'captura_p1', 'valor' => $escuela->captura_p1 ?? 'NO'],
                            2 => ['titulo' => '2° Periodo (Trimestre 2)', 'campo' => 'captura_p2', 'valor' => $escuela->captura_p2 ?? 'NO'],
                            3 => ['titulo' => '3° Periodo (Trimestre 3)', 'campo' => 'captura_p3', 'valor' => $escuela->captura_p3 ?? 'NO'],
                        ];
                    ?>

                    <?php foreach ($periodos as $num => $p): ?>
                        <?php $abierto = ($p['valor'] === 'SI'); ?>
                        <label class="cursor-pointer flex items-center justify-between p-4 rounded-xl border transition-all <?= $abierto ? 'bg-success/10 border-success/40' : 'bg-base-200/50 border-base-300' ?>" id="card_p<?= $num ?>">
                            <div>
                                <span class="font-bold text-sm block text-base-content"><?= $p['titulo'] ?></span>
                                <span class="badge badge-sm mt-1 font-semibold <?= $abierto ? 'badge-success text-white' : 'badge-ghost' ?>" id="badge_p<?= $num ?>">
                                    <?= $abierto ? 'ABIERTO' : 'CERRADO' ?>
                                </span>
                            </div>
                            <input type="checkbox"
                                   name="<?= $p['campo'] ?>"
                                   value="SI"
                                   class="toggle toggle-success toggle-lg toggle-periodo"
                                   data-num="<?= $num ?>"
                                   <?= $abierto ? 'checked' : '' ?>
                                   onchange="actualizarEstiloToggle(this)" />
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary px-6 gap-2">
                        <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Guardar Configuración Global
                    </button>
                </div>
            </form>
        </div>
    </div>

       <!-- SECCIÓN 2: EXCEPCIONES Y PRÓRROGAS POR DOCENTE -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-base-200 pb-3 mb-4">
                <div>
                    <h2 class="card-title text-base text-primary">2. Permisos y Prórrogas por Docente</h2>
                    <p class="text-xs text-base-content/60">
                        Usa <strong>Prórroga Habilitada</strong> para permitir que un maestro capture fuera de fecha, o <strong>Bloqueado</strong> para suspender su captura.
                    </p>
                </div>
                <button type="button" onclick="resetearDocentesGlobal()" class="btn btn-xs btn-outline">
                    Poner todos en "Global"
                </button>
            </div>

            <?php if (empty($docentes)): ?>
                <div class="alert alert-info text-sm">
                    <span>No hay docentes activos registrados en la plantilla.</span>
                </div>
            <?php else: ?>
                <form action="<?= base_url('direccion/calificaciones/guardar-docentes') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="overflow-x-auto border border-base-200 rounded-lg">
                        <table class="table table-zebra table-sm w-full">
                            <thead class="bg-base-200 text-base-content">
                                <tr>
                                    <th class="w-24 text-center">Grupo</th>
                                    <th>Docente</th>
                                    <th>Usuario</th>
                                    <th class="w-64">Regla de Captura</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($docentes as $doc): ?>
                                    <tr class="hover">
                                        <td class="text-center">
                                            <?php if (!empty($doc->grado) && !empty($doc->grupo)): ?>
                                                <span class="badge badge-primary badge-outline font-bold">
                                                    <?= esc($doc->grado) ?>° "<?= esc($doc->grupo) ?>"
                                                </span>
                                            <?php else: ?>
                                                <span class="text-xs text-base-content/40">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="font-semibold text-xs sm:text-sm"><?= esc($doc->nombre) ?></td>
                                        <td class="font-mono text-xs text-base-content/70"><?= esc($doc->usuario) ?></td>
                                        <td>
                                            <select name="permisos[<?= $doc->id_docente ?>]" 
                                                    class="select select-bordered select-sm w-full font-semibold select-permiso-doc <?= $doc->permiso_captura === 'HABILITADO' ? 'select-success' : ($doc->permiso_captura === 'BLOQUEADO' ? 'select-error' : '') ?>"
                                                    onchange="actualizarColorSelect(this)">
                                                <option value="GLOBAL" <?= $doc->permiso_captura === 'GLOBAL' ? 'selected' : '' ?>>
                                                    Global (Seguir regla escuela)
                                                </option>
                                                <option value="HABILITADO" <?= $doc->permiso_captura === 'HABILITADO' ? 'selected' : '' ?>>
                                                    Prórroga Habilitada (Siempre abierto)
                                                </option>
                                                <option value="BLOQUEADO" <?= $doc->permiso_captura === 'BLOQUEADO' ? 'selected' : '' ?>>
                                                    Bloqueado (Captura cerrada)
                                                </option>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-end mt-5">
                        <button type="submit" class="btn btn-neutral px-6 gap-2">
                            <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Guardar Permisos de Docentes
                        </button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

</div>

<script>
function actualizarEstiloToggle(checkbox) {
    const num   = checkbox.getAttribute('data-num');
    const card  = document.getElementById('card_p' + num);
    const badge = document.getElementById('badge_p' + num);

    if (checkbox.checked) {
        card.classList.remove('bg-base-200/50', 'border-base-300');
        card.classList.add('bg-success/10', 'border-success/40');
        badge.classList.remove('badge-ghost');
        badge.classList.add('badge-success', 'text-white');
        badge.textContent = 'ABIERTO';
    } else {
        card.classList.remove('bg-success/10', 'border-success/40');
        card.classList.add('bg-base-200/50', 'border-base-300');
        badge.classList.remove('badge-success', 'text-white');
        badge.classList.add('badge-ghost');
        badge.textContent = 'CERRADO';
    }
}

function setTodosToggles(estado) {
    document.querySelectorAll('.toggle-periodo').forEach(chk => {
        chk.checked = estado;
        actualizarEstiloToggle(chk);
    });
}

function actualizarColorSelect(select) {
    select.classList.remove('select-success', 'select-error');
    if (select.value === 'HABILITADO') {
        select.classList.add('select-success');
    } else if (select.value === 'BLOQUEADO') {
        select.classList.add('select-error');
    }
}

function resetearDocentesGlobal() {
    document.querySelectorAll('.select-permiso-doc').forEach(sel => {
        sel.value = 'GLOBAL';
        actualizarColorSelect(sel);
    });
}
</script>
<?= $this->endSection() ?>
