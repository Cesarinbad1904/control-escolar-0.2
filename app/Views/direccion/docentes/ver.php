<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
<div class="container mx-auto px-4 py-6 max-w-6xl space-y-6">

    <!-- Barra Superior -->
    <div class="flex flex-wrap items-center justify-between gap-4 print:hidden">
        <a href="<?= base_url('direccion/docentes') ?>" class="btn btn-ghost btn-sm gap-2">
            <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Volver a Plantilla Docente
        </a>

        <button type="button" onclick="window.print()" class="btn btn-neutral btn-sm gap-2">
            <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Imprimir Ficha
        </button>
    </div>

    <!-- Cabecera del Docente -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <?php if (!empty($docente->grado) && !empty($docente->grupo)): ?>
                            <span class="badge badge-primary font-bold">Grupo <?= esc($docente->grado) ?>° "<?= esc($docente->grupo) ?>"</span>
                        <?php endif; ?>
                        <?php if (!empty($docente->salon)): ?>
                            <span class="badge badge-outline font-semibold">Salón <?= esc($docente->salon) ?></span>
                        <?php endif; ?>
                        <span class="badge <?= $docente->activo === 'SI' ? 'badge-success text-white' : 'badge-error text-white' ?> font-semibold">
                            <?= $docente->activo === 'SI' ? 'ACTIVO' : 'INACTIVO' ?>
                        </span>
                    </div>
                    <h1 class="text-2xl font-bold text-base-content"><?= esc($docente->nombre) ?></h1>
                    <p class="text-xs text-base-content/60 font-mono mt-0.5">
                        Usuario: <strong><?= esc($docente->usuario) ?></strong> • CURP: <strong><?= esc($docente->curp ?: 'N/A') ?></strong> • RFC: <strong><?= esc($docente->rfc ?: 'N/A') ?></strong>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid de Información -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- 1. Datos Personales -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6 text-sm space-y-2">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-2 text-primary">1. Datos Personales y Contacto</h2>
                <p><span class="text-base-content/60">Estado Civil:</span> <strong><?= esc($docente->estado_civil ?: 'N/A') ?></strong></p>
                <p><span class="text-base-content/60">Teléfono Celular:</span> <strong class="font-mono"><?= esc($docente->tel_cel ?: 'N/A') ?></strong></p>
                <p><span class="text-base-content/60">Teléfono Fijo:</span> <strong class="font-mono"><?= esc($docente->tel_fijo ?: 'N/A') ?></strong></p>
                <p><span class="text-base-content/60">Correo Electrónico:</span> <strong><?= esc($docente->email ?: 'N/A') ?></strong></p>
                <p><span class="text-base-content/60">Dirección:</span> <strong><?= esc($docente->direccion ?: 'N/A') ?></strong></p>
                <p><span class="text-base-content/60">Localidad / Municipio:</span> <strong><?= esc(trim("{$docente->localidad}, {$docente->municipio}", ', ') ?: 'N/A') ?></strong> (C.P. <?= esc($docente->cp ?: 'N/A') ?>)</p>
            </div>
        </div>

        <!-- 2. Contactos de Emergencia -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6 text-sm space-y-3">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-2 text-error">2. Familiares en Caso de Emergencia</h2>
                
                <div class="bg-base-200/40 p-3 rounded-lg border border-base-200">
                    <span class="badge badge-neutral badge-xs mb-1">Contacto 1</span>
                    <p class="font-bold"><?= esc($docente->nombre_fam_1 ?: 'No registrado') ?></p>
                    <p class="text-xs text-base-content/70">Parentesco: <strong><?= esc($docente->parent_fam_1 ?: 'N/A') ?></strong> • Tel: <strong class="font-mono"><?= esc($docente->tel_fam_1 ?: 'N/A') ?></strong></p>
                </div>

                <div class="bg-base-200/40 p-3 rounded-lg border border-base-200">
                    <span class="badge badge-ghost badge-xs mb-1">Contacto 2</span>
                    <p class="font-bold"><?= esc($docente->nombre_fam_2 ?: 'No registrado') ?></p>
                    <p class="text-xs text-base-content/70">Parentesco: <strong><?= esc($docente->parent_fam_2 ?: 'N/A') ?></strong> • Tel: <strong class="font-mono"><?= esc($docente->tel_fam_2 ?: 'N/A') ?></strong></p>
                </div>
            </div>
        </div>

        <!-- 3. Datos Profesionales y Laborales -->
        <div class="card bg-base-100 shadow-sm border border-base-200 lg:col-span-2">
            <div class="card-body p-6 text-sm">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-4 text-primary">3. Datos Profesionales y Laborales</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div><span class="text-xs text-base-content/60 block">Categoría</span><strong><?= esc($docente->categoria ?: 'N/A') ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Estado Categoría</span><strong><?= esc($docente->estado_categoria ?: 'N/A') ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Años de Servicio</span><strong><?= esc($docente->anios_servicio ?: '0') ?></strong></div>

                    <div><span class="text-xs text-base-content/60 block">Clave ISSEMYM</span><strong class="font-mono"><?= esc($docente->clave_issemym ?: 'N/A') ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Clave Servidor Público</span><strong class="font-mono"><?= esc($docente->clave_sp ?: 'N/A') ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Grado Máximo Estudios</span><strong><?= esc($docente->grado_estudios ?: 'N/A') ?></strong></div>

                    <div><span class="text-xs text-base-content/60 block">Plaza 1</span><strong class="font-mono"><?= esc($docente->num_plaza_1 ?: 'N/A') ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Ingreso Plaza 1</span><strong><?= !empty($docente->fec_ing_p1) ? date('d/m/Y', strtotime($docente->fec_ing_p1)) : 'N/A' ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Ingreso al GEM</span><strong><?= !empty($docente->fec_gem) ? date('d/m/Y', strtotime($docente->fec_gem)) : 'N/A' ?></strong></div>

                    <div><span class="text-xs text-base-content/60 block">Plaza 2</span><strong class="font-mono"><?= esc($docente->num_plaza_2 ?: 'N/A') ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Ingreso Plaza 2</span><strong><?= !empty($docente->fec_ing_p2) ? date('d/m/Y', strtotime($docente->fec_ing_p2)) : 'N/A' ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Ingreso a la Función</span><strong><?= !empty($docente->fec_ing_funcion) ? date('d/m/Y', strtotime($docente->fec_ing_funcion)) : 'N/A' ?></strong></div>

                    <div class="md:col-span-3"><span class="text-xs text-base-content/60 block">Preparación Inicial</span><strong><?= esc($docente->preparacion_inicial ?: 'N/A') ?></strong></div>

                    <div><span class="text-xs text-base-content/60 block">Carrera Magisterial</span><strong><?= esc($docente->inic_carr_mag ?: 'NO') ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Ingreso C.M.</span><strong><?= !empty($docente->fec_cm) ? date('d/m/Y', strtotime($docente->fec_cm)) : 'N/A' ?></strong></div>
                    <div><span class="text-xs text-base-content/60 block">Dictamen C.M.</span><strong><?= esc($docente->num_dic_cm ?: 'N/A') ?></strong></div>

                    <div><span class="text-xs text-base-content/60 block">Nivel</span><strong><?= esc($docente->nivel ?: 'N/A') ?></strong></div>
                    <div class="md:col-span-2"><span class="text-xs text-base-content/60 block">Vertiente</span><strong><?= esc($docente->vertiente ?: 'N/A') ?></strong></div>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>
