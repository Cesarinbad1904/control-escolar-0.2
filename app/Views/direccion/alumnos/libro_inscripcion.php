<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
<div class="max-w-[98%] mx-auto py-6 space-y-6">

    <!-- Encabezado y Acción Principal (Exportar CSV) -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-base-100 p-6 rounded-2xl shadow-sm border border-base-300">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="badge badge-primary badge-outline font-semibold">Control Escolar</span>
                <?php if (!empty($escuela->ciclo_escolar)): ?>
                    <span class="badge badge-ghost text-xs">Ciclo <?= esc($escuela->ciclo_escolar) ?></span>
                <?php endif; ?>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-base-content tracking-tight">
                Libro de Inscripción
            </h1>
            <p class="text-sm text-base-content/70 mt-1">
                Padrón oficial de alumnos activos. Edad calculada al 
                <span class="font-semibold text-base-content"><?= date('d/m/Y', strtotime($fechaReferencia)) ?></span>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="<?= base_url('direccion/alumnos/libro-inscripcion/exportar') . '?' . http_build_query(['grado' => $gradoSeleccionado, 'grupo' => $grupoSeleccionado]) ?>" 
               class="btn btn-success text-white shadow-sm">
                <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Exportar a Excel (CSV)
            </a>
        </div>
    </div>

    <!-- Tarjetas de Resumen Estadístico (daisyUI stats) -->
    <div class="stats stats-vertical lg:stats-horizontal shadow-sm border border-base-300 w-full bg-base-100">
        
        <div class="stat">
            <div class="stat-figure text-primary">
                <svg xmlns="http://w3.org" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <div class="stat-title font-medium">Total Alumnos Activos</div>
            <div class="stat-value text-primary"><?= number_format($resumen['total']) ?></div>
            <div class="stat-desc">Sin registro de baja</div>
        </div>

        <div class="stat">
            <div class="stat-figure text-info">
                <span class="badge badge-info badge-lg font-bold text-white">H</span>
            </div>
            <div class="stat-title font-medium">Hombres</div>
            <div class="stat-value text-info"><?= number_format($resumen['hombres']) ?></div>
            <div class="stat-desc">
                <?= $resumen['total'] > 0 ? round(($resumen['hombres'] / $resumen['total']) * 100, 1) : 0 ?>% de la matrícula filtrada
            </div>
        </div>

        <div class="stat">
            <div class="stat-figure text-secondary">
                <span class="badge badge-secondary badge-lg font-bold text-white">M</span>
            </div>
            <div class="stat-title font-medium">Mujeres</div>
            <div class="stat-value text-secondary"><?= number_format($resumen['mujeres']) ?></div>
            <div class="stat-desc">
                <?= $resumen['total'] > 0 ? round(($resumen['mujeres'] / $resumen['total']) * 100, 1) : 0 ?>% de la matrícula filtrada
            </div>
        </div>

        <div class="stat">
            <div class="stat-title font-medium mb-1">Distribución por Grado</div>
            <div class="flex flex-wrap gap-1.5 mt-1">
                <?php if (!empty($resumen['porGrado'])): ?>
                    <?php foreach ($resumen['porGrado'] as $g => $cant): ?>
                        <span class="badge badge-neutral badge-outline font-semibold">
                            <?= esc($g) ?>°: <?= $cant ?>
                        </span>
                    <?php endforeach; ?>
                <?php else: ?>
                    <span class="text-sm text-base-content/50">Sin registros</span>
                <?php endif; ?>
            </div>
            <div class="stat-desc mt-2">Alumnos inscritos por nivel</div>
        </div>
    </div>

    <!-- Barra de Filtros -->
    <div class="card bg-base-100 shadow-sm border border-base-300">
        <div class="card-body p-4">
            <form method="GET" action="<?= base_url('direccion/alumnos/libro-inscripcion') ?>" class="flex flex-wrap items-end gap-4">
                
                <div class="form-control w-full sm:w-44">
                    <label class="label py-1">
                        <span class="label-text font-semibold text-xs uppercase tracking-wider">Grado</span>
                    </label>
                    <select name="grado" class="select select-bordered select-sm w-full">
                        <option value="">Todos los grados</option>
                        <?php foreach ($gradosDisponibles as $g): ?>
                            <option value="<?= esc($g) ?>" <?= ($gradoSeleccionado == $g) ? 'selected' : '' ?>>
                                <?= esc($g) ?>° Grado
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-control w-full sm:w-44">
                    <label class="label py-1">
                        <span class="label-text font-semibold text-xs uppercase tracking-wider">Grupo</span>
                    </label>
                    <select name="grupo" class="select select-bordered select-sm w-full">
                        <option value="">Todos los grupos</option>
                        <?php foreach ($gruposDisponibles as $grp): ?>
                            <option value="<?= esc($grp) ?>" <?= ($grupoSeleccionado == $grp) ? 'selected' : '' ?>>
                                Grupo "<?= esc($grp) ?>"
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filtrar
                    </button>

                    <?php if (!empty($gradoSeleccionado) || !empty($grupoSeleccionado)): ?>
                        <a href="<?= base_url('direccion/alumnos/libro-inscripcion') ?>" class="btn btn-ghost btn-sm">
                            Limpiar filtros
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabla de Datos -->
    <div class="card bg-base-100 shadow-sm border border-base-300 overflow-hidden">
        <div class="overflow-x-auto max-h-[65vh]">
            <table class="table table-zebra table-xs md:table-sm table-pin-rows w-full">
                <thead>
                    <tr class="bg-base-200 text-base-content uppercase text-xs">
                        <th class="text-center">No</th>
                        <th class="text-center">Grado</th>
                        <th>Nombre</th>
                        <th>CURP</th>
                        <th class="text-center">Años</th>
                        <th class="text-center">Meses</th>
                        <th class="text-center">Días</th>
                        <th class="text-center">Sexo</th>
                        <th class="text-center">Grupo</th>
                        <th>Tutor</th>
                        <th>Colonia</th>
                        <th>Calle y Núm.</th>
                        <th>Localidad</th>
                        <th>Municipio</th>
                        <th class="text-center">CP</th>
                        <th>Teléfono</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($alumnos)): ?>
                        <tr>
                            <td colspan="16" class="text-center py-10 text-base-content/60">
                                No se encontraron alumnos activos con los filtros seleccionados.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($alumnos as $i => $al): ?>
                            <tr class="hover">
                                <td class="text-center font-mono text-base-content/70"><?= $i + 1 ?></td>
                                <td class="text-center font-bold"><?= esc($al->grado) ?></td>
                                <td class="font-semibold whitespace-nowrap"><?= esc($al->nombre_completo) ?></td>
                                <td class="font-mono text-xs"><?= esc($al->curp) ?></td>
                                <td class="text-center"><?= esc($al->edad_anios) ?></td>
                                <td class="text-center"><?= esc($al->edad_meses) ?></td>
                                <td class="text-center"><?= esc($al->edad_dias) ?></td>
                                <td class="text-center">
                                    <?php if ($al->sexo_corto === 'H'): ?>
                                        <span class="badge badge-info badge-xs text-white font-bold">H</span>
                                    <?php elseif ($al->sexo_corto === 'M'): ?>
                                        <span class="badge badge-secondary badge-xs text-white font-bold">M</span>
                                    <?php else: ?>
                                        <?= esc($al->sexo_corto) ?>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center font-bold"><?= esc($al->grupo) ?></td>
                                <td class="whitespace-nowrap"><?= esc($al->tutor_completo ?: 'SIN TUTOR REGISTRADO') ?></td>
                                <td class="whitespace-nowrap"><?= esc($al->colonia_dom) ?></td>
                                <td class="whitespace-nowrap"><?= esc($al->calle_num_dom) ?></td>
                                <td class="whitespace-nowrap"><?= esc($al->localidad_dom) ?></td>
                                <td class="whitespace-nowrap"><?= esc($al->municipio_dom) ?></td>
                                <td class="text-center font-mono text-xs"><?= esc($al->cp) ?></td>
                                <td class="font-mono text-xs whitespace-nowrap">
                                    <?= esc($al->telefono_1 ?: $al->telefono_emer) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
