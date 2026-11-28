<?= $this->extend('layouts/docente') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-6 max-w-6xl space-y-6">

    <!-- Barra Superior de Navegación e Impresión -->
    <div class="flex flex-wrap items-center justify-between gap-4 print:hidden">
        <a href="<?= base_url('docentes/mi-grupo') ?>" class="btn btn-ghost btn-sm gap-2">
            <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Volver a Mi Grupo
        </a>

        <button type="button" onclick="window.print()" class="btn btn-neutral btn-sm gap-2">
            <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Imprimir Expediente
        </button>
    </div>

    <!-- Cabecera del Alumno -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="badge badge-primary font-bold">
                            <?= esc($alumno->grado) ?>° "<?= esc($alumno->grupo) ?>"
                        </span>
                        <span class="badge badge-outline font-mono text-xs">
                            <?= esc($alumno->curp) ?>
                        </span>
                    </div>
                    <h1 class="text-2xl font-bold text-base-content">
                        <?= esc(trim("{$alumno->nombre_alumno} {$alumno->primer_apellido_alumno} {$alumno->segundo_apellido_alumno}")) ?>
                    </h1>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs bg-base-200/50 p-3 rounded-xl border border-base-200">
                    <div>
                        <span class="text-base-content/60 block">Sexo</span>
                        <strong class="text-sm"><?= esc($alumno->sexo_alumno) ?></strong>
                    </div>
                    <div>
                        <span class="text-base-content/60 block">Fecha Nacimiento</span>
                        <strong class="text-sm"><?= date('d/m/Y', strtotime($alumno->fec_nac_alumno)) ?></strong>
                    </div>
                    <div>
                        <span class="text-base-content/60 block">Tipo de Sangre</span>
                        <strong class="text-sm text-error"><?= esc($alumno->tipo_sangre ?: 'NR') ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid de Información Detallada -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- 1. Domicilio y Contacto -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-3 text-primary">
                    Domicilio y Contacto
                </h2>
                <div class="space-y-2.5 text-sm">
                    <p><span class="text-base-content/60">Calle y Número:</span> <strong><?= esc($alumno->calle_num_dom) ?></strong></p>
                    <p><span class="text-base-content/60">Colonia:</span> <strong><?= esc($alumno->colonia_dom) ?></strong></p>
                    <p><span class="text-base-content/60">Localidad / Municipio:</span> <strong><?= esc("{$alumno->localidad_dom}, {$alumno->municipio_dom}") ?></strong> (C.P. <?= esc($alumno->cp) ?>)</p>
                    <p><span class="text-base-content/60">Entre calles:</span> <strong><?= esc("{$alumno->entre_calle_1} y {$alumno->entre_calle_2}") ?></strong></p>
                    <p><span class="text-base-content/60">Referencia:</span> <?= esc($alumno->referencia_dom) ?></p>
                    <div class="divider my-1"></div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 font-mono text-xs">
                        <div class="bg-base-200/50 p-2 rounded">
                            <span class="text-base-content/60 block font-sans">Tel. Principal</span>
                            <strong><?= esc($alumno->telefono_1) ?></strong>
                        </div>
                        <div class="bg-base-200/50 p-2 rounded">
                            <span class="text-base-content/60 block font-sans">Tel. Secundario</span>
                            <strong><?= esc($alumno->telefono_2) ?></strong>
                        </div>
                        <div class="bg-error/10 p-2 rounded text-error">
                            <span class="block font-sans">Tel. Emergencia</span>
                            <strong><?= esc($alumno->telefono_emer) ?></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Datos Familiares y Socioeconómicos -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-3 text-primary">
                    Entorno Familiar y Académico
                </h2>
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <span class="text-base-content/60 text-xs block">Vive con</span>
                        <strong><?= esc($alumno->vive_con) ?></strong>
                    </div>
                    <div>
                        <span class="text-base-content/60 text-xs block">Sostén económico</span>
                        <strong><?= esc($alumno->sosten_econ) ?></strong>
                    </div>
                    <div>
                        <span class="text-base-content/60 text-xs block">Personas en hogar</span>
                        <strong><?= esc($alumno->num_personas) ?></strong>
                    </div>
                    <div>
                        <span class="text-base-content/60 text-xs block">Años preescolar</span>
                        <strong><?= esc($alumno->anios_prescolar) ?></strong>
                    </div>
                    <div class="col-span-2">
                        <span class="text-base-content/60 text-xs block">Escuela de procedencia</span>
                        <strong><?= esc($alumno->nombre_escuela_procedencia) ?></strong>
                    </div>
                    <div class="col-span-2">
                        <span class="text-base-content/60 text-xs block mb-1">Recursos en casa</span>
                        <div class="flex flex-wrap gap-1.5">
                            <?php if ($alumno->computadora === 'SI'): ?><span class="badge badge-info badge-sm text-white">Computadora</span><?php endif; ?>
                            <?php if ($alumno->tablet === 'SI'): ?><span class="badge badge-info badge-sm text-white">Tablet</span><?php endif; ?>
                            <?php if ($alumno->internet_casa === 'SI'): ?><span class="badge badge-success badge-sm text-white">Internet Casa</span><?php endif; ?>
                            <?php if ($alumno->internet_movil === 'SI'): ?><span class="badge badge-success badge-sm text-white">Internet Móvil</span><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3. Datos de Tutores -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-3 text-primary">
                    Tutores Registrados
                </h2>
                <div class="space-y-4 text-sm">
                    <!-- Tutor 1 -->
                    <div class="bg-base-200/40 p-3 rounded-lg border border-base-200">
                        <div class="flex justify-between items-center mb-1">
                            <span class="badge badge-neutral badge-xs">Tutor Principal</span>
                            <span class="text-xs font-semibold text-primary"><?= esc($alumno->parentesco_tutor ?? '') ?></span>
                        </div>
                        <p class="font-bold">
                            <?= esc(trim("{$alumno->nombre_tutor} {$alumno->primer_apellido_tutor} {$alumno->segundo_apellido_tutor}")) ?>
                        </p>
                        <p class="text-xs text-base-content/70 mt-1">
                            Ocupación: <strong><?= esc($alumno->ocupacion_tutor ?? 'N/A') ?></strong> • Estudios: <?= esc($alumno->estudios_tutor ?? 'N/A') ?>
                        </p>
                    </div>

                                      <!-- Tutor 2 -->
                    <?php if (!empty($alumno->nombre_tutor2)): ?>
                        <div class="bg-base-200/40 p-3 rounded-lg border border-base-200">
                            <div class="flex justify-between items-center mb-1">
                                <span class="badge badge-ghost badge-xs">Segundo Tutor</span>
                                <span class="text-xs font-semibold"><?= esc($alumno->parentesco_tutor2 ?? '') ?></span>
                            </div>
                            <p class="font-bold">
                                <?= esc(trim("{$alumno->nombre_tutor2} {$alumno->primer_apellido_tutor2} {$alumno->segundo_apellido_tutor2}")) ?>
                            </p>
                            <p class="text-xs text-base-content/70 mt-1">
                                Ocupación: <strong><?= esc($alumno->ocupacion_tutor2 ?? 'N/A') ?></strong> • Contacto: <?= esc($alumno->rs_user_tutor2 ?? 'N/A') ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 4. Historial Médico -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-3 text-error">
                    Información Médica y Salud
                </h2>
                <div class="space-y-2.5 text-sm">
                    <div class="grid grid-cols-3 gap-2 text-center bg-base-200/40 p-2 rounded-lg">
                        <div>
                            <span class="text-xs text-base-content/60 block">Estatura</span>
                            <strong><?= esc($alumno->estatura ?? '-') ?> cm</strong>
                        </div>
                        <div>
                            <span class="text-xs text-base-content/60 block">Peso</span>
                            <strong><?= esc($alumno->peso ?? '-') ?> kg</strong>
                        </div>
                        <div>
                            <span class="text-xs text-base-content/60 block">Lentes</span>
                            <strong><?= esc($alumno->lentes ?? 'NO') ?></strong>
                        </div>
                    </div>

                    <p><span class="text-base-content/60">Institución médica:</span> <strong><?= esc($alumno->institucion_dh ?? 'N/A') ?></strong></p>
                    <p><span class="text-base-content/60">Alergia a medicamentos:</span> <strong class="text-error"><?= esc($alumno->alergia_medicamento ?? 'NO') ?></strong></p>
                    <p><span class="text-base-content/60">Alergia a alimentos:</span> <strong class="text-warning"><?= esc($alumno->alergia_alimento ?? 'NO') ?></strong></p>
                    <p><span class="text-base-content/60">Discapacidad / Condición:</span> <strong><?= esc($alumno->discapacidad ?? 'NINGUNA') ?></strong></p>
                    <p><span class="text-base-content/60">Enfermedad crónica:</span> <strong><?= esc($alumno->enfermedad_cronica ?? 'NINGUNA') ?></strong></p>
                    <?php if (!empty($alumno->recomendaciones) && strtoupper($alumno->recomendaciones) !== 'NINGUNA'): ?>
                        <div class="alert alert-warning text-xs py-2 mt-2">
                            <span><strong>Recomendaciones:</strong> <?= esc($alumno->recomendaciones) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

