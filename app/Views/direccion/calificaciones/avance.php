<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
<div class="container mx-auto px-4 py-6 max-w-7xl space-y-6">

    <!-- Encabezado y Selector de Periodo -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-5 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-xl sm:text-2xl font-bold text-base-content">Monitor de Avance de Captura</h1>
                        <span class="badge badge-sm font-semibold <?= $periodoAbierto ? 'badge-success text-white' : 'badge-warning' ?>">
                            <?= $periodoAbierto ? 'Captura Global Abierta' : 'Captura Global Cerrada' ?>
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-base-content/70 mt-1">
                        Supervisión general del progreso de evaluación por grupo y docente • Ciclo <strong><?= esc($cicloEscolar) ?></strong>
                    </p>
                </div>

                <!-- Pestañas de Trimestre + Botón Control -->
                <div class="flex flex-wrap items-center gap-3">
                    <div role="tablist" class="tabs tabs-boxed bg-base-200 p-1">
                        <?php for ($p = 1; $p <= 3; $p++): ?>
                            <a href="<?= base_url("direccion/calificaciones/avance?periodo={$p}") ?>" 
                               role="tab" 
                               class="tab font-semibold text-xs sm:text-sm <?= $periodo === $p ? 'tab-active bg-primary text-primary-content' : '' ?>">
                                <?= $p ?>° Periodo
                            </a>
                        <?php endfor; ?>
                    </div>
                    
                    <?php if(session()->get('direccion_usuario') === 'root' || session()->get('direccion_usuario') === 'admin'): ?> 
                    <a href="<?= base_url('direccion/calificaciones/control') ?>" class="btn btn-outline btn-sm h-9 gap-1.5">
                        Configurar Apertura
                    </a>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Tarjetas de Indicadores Globales -->
    <div class="stats stats-vertical md:stats-horizontal shadow-sm border border-base-200 bg-base-100 w-full">
        
        <div class="stat">
            <div class="stat-title font-medium">Avance General Escuela</div>
            <div class="stat-value text-primary"><?= $porcentajeGlobal ?>%</div>
            <div class="stat-desc"><?= $totalEvaluadosEscuela ?> de <?= $totalAlumnosEscuela ?> alumnos evaluados</div>
        </div>

        <div class="stat">
            <div class="stat-title font-medium">Grupos Completados (100%)</div>
            <div class="stat-value text-success"><?= $gruposCompletos ?></div>
            <div class="stat-desc">De un total de <?= count($gruposResumen) ?> grupos activos</div>
        </div>

        <div class="stat">
            <div class="stat-title font-medium">Grupos en Proceso</div>
            <div class="stat-value text-warning"><?= $gruposEnProceso ?></div>
            <div class="stat-desc">Captura parcial iniciada</div>
        </div>

        <div class="stat">
            <div class="stat-title font-medium">Grupos Sin Iniciar (0%)</div>
            <div class="stat-value text-error"><?= $gruposSinIniciar ?></div>
            <div class="stat-desc">Sin calificaciones capturadas aún</div>
        </div>

    </div>

    <!-- Tabla de Avance por Grupo -->
    <div class="card bg-base-100 shadow-md border border-base-200 overflow-hidden">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full">
                    <thead class="bg-base-200 text-base-content">
                        <tr>
                            <th class="w-24 text-center">Grupo</th>
                            <th>Docente Titular</th>
                            <th class="text-center">Permiso Docente</th>
                            <th class="text-center">Evaluados / Total</th>
                            <th class="w-64">Progreso de Captura</th>
                            <th class="text-center">Estatus</th>
                            <th class="text-center">Detalle</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($gruposResumen)): ?>
                            <tr>
                                <td colspan="7" class="text-center py-8 text-base-content/60">
                                    No hay grupos con alumnos inscritos activos.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($gruposResumen as $g): ?>
                                <?php
                                    $pct = $g['porcentaje'];
                                    if ($pct === 100) {
                                        $colorProgress = 'progress-success';
                                        $badgeEstatus  = '<span class="badge badge-success text-white badge-sm font-semibold">Completado</span>';
                                    } elseif ($pct > 0) {
                                        $colorProgress = 'progress-warning';
                                        $badgeEstatus  = '<span class="badge badge-warning badge-sm font-semibold">En proceso</span>';
                                    } else {
                                        $colorProgress = 'progress-error';
                                        $badgeEstatus  = '<span class="badge badge-error text-white badge-sm font-semibold">Sin iniciar</span>';
                                    }
                                ?>
                                <tr class="hover">
                                    <td class="text-center">
                                        <span class="badge badge-primary badge-outline font-bold">
                                            <?= esc($g['grado']) ?>° "<?= esc($g['grupo']) ?>"
                                        </span>
                                    </td>
                                    <td class="font-semibold text-xs sm:text-sm">
                                        <?= esc($g['docente']) ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($g['permiso_docente'] === 'HABILITADO'): ?>
                                            <span class="badge badge-success badge-outline badge-xs font-semibold">Prórroga Activa</span>
                                        <?php elseif ($g['permiso_docente'] === 'BLOQUEADO'): ?>
                                            <span class="badge badge-error badge-outline badge-xs font-semibold">Bloqueado</span>
                                        <?php else: ?>
                                            <span class="text-xs text-base-content/50">Global</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center font-mono text-xs">
                                        <strong><?= $g['evaluados'] ?></strong> / <?= $g['total_alumnos'] ?>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-2">
                                            <progress class="progress <?= $colorProgress ?> w-full h-2.5" value="<?= $pct ?>" max="100"></progress>
                                            <span class="font-mono text-xs font-bold w-10 text-right"><?= $pct ?>%</span>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?= $badgeEstatus ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= base_url("direccion/calificaciones?grado={$g['grado']}&grupo={$g['grupo']}") ?>" 
                                           class="btn btn-xs btn-ghost text-primary"
                                           title="Ver sábana de calificaciones de este grupo">
                                            Ver calificaciones →
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
