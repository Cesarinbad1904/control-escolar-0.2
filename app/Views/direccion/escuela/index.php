<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
<div class="container mx-auto px-4 py-6 max-w-5xl space-y-6">

    <!-- Encabezado -->
    <div class="border-b border-base-300 pb-4">
        <h1 class="text-2xl font-bold text-base-content">Datos de la Escuela y Ciclo Escolar</h1>
        <p class="text-sm text-base-content/70">Configura la información oficial del plantel utilizada en encabezados, reportes y cálculo de edades</p>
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

    <?php if (session()->getFlashdata('errors')): ?>
        <div role="alert" class="alert alert-error shadow-sm">
            <div>
                <h3 class="font-bold">Revisa los siguientes campos:</h3>
                <ul class="list-disc list-inside text-sm mt-1">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('direccion/escuela/actualizar') ?>" method="post" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Tarjeta 1: Identidad Institucional -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-4 text-primary">
                    1. Identidad Institucional
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="form-control md:col-span-2">
                        <label class="label" for="nombre">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Nombre Oficial de la Escuela</span>
                        </label>
                        <input type="text" id="nombre" name="nombre" maxlength="50" value="<?= old('nombre', $escuela->nombre) ?>" class="input input-bordered input-sm h-10 uppercase" required>
                    </div>

                    <div class="form-control">
                        <label class="label" for="cct">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Clave de Centro de Trabajo (CCT)</span>
                        </label>
                        <input type="text" id="cct" name="cct" maxlength="12" value="<?= old('cct', $escuela->cct) ?>" class="input input-bordered input-sm h-10 font-mono uppercase" required>
                    </div>

                    <div class="form-control">
                        <label class="label" for="turno">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Turno</span>
                        </label>
                        <select id="turno" name="turno" class="select select-bordered select-sm h-10" required>
                            <?php $turnoActual = old('turno', $escuela->turno); ?>
                            <option value="MATUTINO" <?= $turnoActual === 'MATUTINO' ? 'selected' : '' ?>>MATUTINO</option>
                            <option value="VESPERTINO" <?= $turnoActual === 'VESPERTINO' ? 'selected' : '' ?>>VESPERTINO</option>
                            <option value="TIEMPO COMPLETO" <?= $turnoActual === 'TIEMPO COMPLETO' ? 'selected' : '' ?>>TIEMPO COMPLETO</option>
                        </select>
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label" for="nombre_director">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Nombre del Director(a)</span>
                        </label>
                        <input type="text" id="nombre_director" name="nombre_director" maxlength="50" value="<?= old('nombre_director', $escuela->nombre_director) ?>" class="input input-bordered input-sm h-10 uppercase" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 2: Ubicación y Contacto -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-4 text-primary">
                    2. Ubicación y Contacto del Plantel
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="form-control md:col-span-3">
                        <label class="label" for="calle_num">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Calle y Número</span>
                        </label>
                        <input type="text" id="calle_num" name="calle_num" maxlength="100" value="<?= old('calle_num', $escuela->calle_num) ?>" class="input input-bordered input-sm h-10 uppercase" required>
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label" for="colonia">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Colonia / Localidad</span>
                        </label>
                        <input type="text" id="colonia" name="colonia" maxlength="100" value="<?= old('colonia', $escuela->colonia) ?>" class="input input-bordered input-sm h-10 uppercase" required>
                    </div>

                    <div class="form-control">
                        <label class="label" for="municipio">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Municipio</span>
                        </label>
                        <input type="text" id="municipio" name="municipio" maxlength="50" value="<?= old('municipio', $escuela->municipio) ?>" class="input input-bordered input-sm h-10 uppercase" required>
                    </div>

                    <div class="form-control">
                        <label class="label" for="telefono">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Teléfono (10 dígitos)</span>
                        </label>
                        <input type="text" id="telefono" name="telefono" maxlength="10" value="<?= old('telefono', $escuela->telefono) ?>" class="input input-bordered input-sm h-10 font-mono" required>
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label" for="email">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Correo Electrónico Institucional</span>
                        </label>
                        <input type="email" id="email" name="email" maxlength="50" value="<?= old('email', $escuela->email) ?>" class="input input-bordered input-sm h-10" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Parámetros del Ciclo Escolar -->
        <div class="card bg-base-100 shadow-sm border border-primary/30">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-4 text-primary">
                    3. Parámetros del Ciclo Escolar Actual
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <div class="form-control">
                        <label class="label" for="ciclo_escolar">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Ciclo Escolar</span>
                        </label>
                        <input type="text" id="ciclo_escolar" name="ciclo_escolar" maxlength="20" placeholder="Ej. 2026-2027" value="<?= old('ciclo_escolar', $escuela->ciclo_escolar) ?>" class="input input-bordered input-sm h-10 font-mono" required>
                        <label class="label">
                            <span class="label-text-alt text-base-content/60">Aparecerá en reportes, listados y portal docente.</span>
                        </label>
                    </div>

                    <div class="form-control">
                        <label class="label" for="fecha_referencia">
                            <span class="label-text font-semibold"><span class="text-error">*</span> Fecha de Referencia para Edad</span>
                        </label>
                        <input type="date" id="fecha_referencia" name="fecha_referencia" value="<?= old('fecha_referencia', $escuela->fecha_referencia) ?>" class="input input-bordered input-sm h-10 font-mono" required>
                        <label class="label">
                            <span class="label-text-alt text-base-content/60">Normalmente el <strong>1° de septiembre</strong> del ciclo vigente <br/>(usada para calcular años cumplidos en estadística y listas).</span>
                        </label>
                    </div>
                </div>

                                <div class="card-actions justify-end pt-6 mt-4 border-t border-base-200">
                    <button type="submit" class="btn btn-primary px-8 gap-2">
                        <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Guardar Configuración
                    </button>
                </div>
            </div>
        </div>

    </form>

</div>
<?= $this->endSection() ?>

