<?= $this->extend('layouts/docente') ?>

<?= $this->section('content') ?>
<div class="container mx-auto px-4 py-6 max-w-6xl space-y-6">

    <!-- Encabezado y Asignación Escolar (Solo Lectura) -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-base-content">Mi Expediente Profesional y Personal</h1>
                    <p class="text-sm text-base-content/70 mt-1">
                        Mantén actualizada tu información personal, contactos de emergencia y datos laborales.
                    </p>
                </div>

                <!-- Datos controlados exclusivamente por Dirección Escolar -->
                <div class="flex flex-wrap items-center gap-3 bg-base-200/70 p-3.5 rounded-xl border border-base-300">
                    <div>
                        <span class="text-[11px] uppercase font-bold text-base-content/50 block">Usuario</span>
                        <span class="font-mono text-sm font-bold"><?= esc($docente->usuario) ?></span>
                    </div>
                    <div class="divider divider-horizontal mx-0"></div>
                    <div>
                        <span class="text-[11px] uppercase font-bold text-base-content/50 block">Grupo Asignado</span>
                        <span class="badge badge-primary font-bold"><?= esc($docente->grado) ?>° "<?= esc($docente->grupo) ?>"</span>
                    </div>
                    <div class="divider divider-horizontal mx-0"></div>
                    <div>
                        <span class="text-[11px] uppercase font-bold text-base-content/50 block">Salón</span>
                        <span class="font-bold text-sm"><?= esc($docente->salon ?: 'N/A') ?></span>
                    </div>
                    <div class="divider divider-horizontal mx-0"></div>
                    <div>
                        <span class="text-[11px] uppercase font-bold text-base-content/50 block">Estatus</span>
                        <span class="badge badge-success text-white badge-sm font-semibold">ACTIVO</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alertas de Datos Generales -->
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
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- FORMULARIO 1: EXPEDIENTE PERSONAL Y PROFESIONAL -->
    <form action="<?= base_url('docentes/mi-perfil/actualizar-datos') ?>" method="post" class="space-y-6">
        <?= csrf_field() ?>

        <!-- Tarjeta 1: Datos Personales y Domicilio -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-4 text-primary">
                    1. Datos Personales y Domicilio
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-semibold"><span class="text-error">*</span> Nombre Completo</span></label>
                        <input type="text" name="nombre" maxlength="50" value="<?= old('nombre', $docente->nombre) ?>" class="input input-bordered input-sm h-10 uppercase" required>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">CURP</span></label>
                        <input type="text" name="curp" maxlength="18" value="<?= old('curp', $docente->curp) ?>" class="input input-bordered input-sm h-10 font-mono uppercase">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">RFC</span></label>
                        <input type="text" name="rfc" maxlength="13" value="<?= old('rfc', $docente->rfc) ?>" class="input input-bordered input-sm h-10 font-mono uppercase">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Estado Civil</span></label>
                        <select name="estado_civil" class="select select-bordered select-sm h-10">
                            <?php $ec = old('estado_civil', $docente->estado_civil); ?>
                            <option value="">Selecciona...</option>
                            <option value="SOLTERO(A)" <?= $ec === 'SOLTERO(A)' ? 'selected' : '' ?>>SOLTERO(A)</option>
                            <option value="CASADO(A)" <?= $ec === 'CASADO(A)' ? 'selected' : '' ?>>CASADO(A)</option>
                            <option value="UNIÓN LIBRE" <?= $ec === 'UNIÓN LIBRE' ? 'selected' : '' ?>>UNIÓN LIBRE</option>
                            <option value="DIVORCIADO(A)" <?= $ec === 'DIVORCIADO(A)' ? 'selected' : '' ?>>DIVORCIADO(A)</option>
                            <option value="VIUDO(A)" <?= $ec === 'VIUDO(A)' ? 'selected' : '' ?>>VIUDO(A)</option>
                        </select>
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Correo Electrónico</span></label>
                        <input type="email" name="email" maxlength="50" value="<?= old('email', $docente->email) ?>" class="input input-bordered input-sm h-10">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Teléfono Celular (10 dígitos)</span></label>
                        <input type="text" name="tel_cel" maxlength="10" value="<?= old('tel_cel', $docente->tel_cel) ?>" class="input input-bordered input-sm h-10 font-mono">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Teléfono Fijo (10 dígitos)</span></label>
                        <input type="text" name="tel_fijo" maxlength="10" value="<?= old('tel_fijo', $docente->tel_fijo) ?>" class="input input-bordered input-sm h-10 font-mono">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Código Postal</span></label>
                        <input type="text" name="cp" maxlength="5" value="<?= old('cp', $docente->cp) ?>" class="input input-bordered input-sm h-10 font-mono">
                    </div>

                    <div class="form-control md:col-span-3">
                        <label class="label"><span class="label-text font-semibold">Calle y Número</span></label>
                        <input type="text" name="direccion" maxlength="100" value="<?= old('direccion', $docente->direccion) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-semibold">Localidad / Colonia</span></label>
                        <input type="text" name="localidad" maxlength="100" value="<?= old('localidad', $docente->localidad) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Municipio</span></label>
                        <input type="text" name="municipio" maxlength="100" value="<?= old('municipio', $docente->municipio) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>
                </div>
            </div>
        </div>

               <!-- Tarjeta 2: Contactos de Emergencia -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-4 text-error">
                    2. Familiares en Caso de Emergencia
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Nombre Familiar 1</span></label>
                        <input type="text" name="nombre_fam_1" maxlength="50" value="<?= old('nombre_fam_1', $docente->nombre_fam_1) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Parentesco 1</span></label>
                        <input type="text" name="parent_fam_1" maxlength="20" value="<?= old('parent_fam_1', $docente->parent_fam_1) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Teléfono 1 (10 dígitos)</span></label>
                        <input type="text" name="tel_fam_1" maxlength="10" value="<?= old('tel_fam_1', $docente->tel_fam_1) ?>" class="input input-bordered input-sm h-10 font-mono">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Nombre Familiar 2</span></label>
                        <input type="text" name="nombre_fam_2" maxlength="50" value="<?= old('nombre_fam_2', $docente->nombre_fam_2) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Parentesco 2</span></label>
                        <input type="text" name="parent_fam_2" maxlength="20" value="<?= old('parent_fam_2', $docente->parent_fam_2) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Teléfono 2 (10 dígitos)</span></label>
                        <input type="text" name="tel_fam_2" maxlength="10" value="<?= old('tel_fam_2', $docente->tel_fam_2) ?>" class="input input-bordered input-sm h-10 font-mono">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjeta 3: Datos Profesionales y Laborales -->
        <div class="card bg-base-100 shadow-sm border border-base-200">
            <div class="card-body p-6">
                <h2 class="card-title text-base border-b border-base-200 pb-2 mb-4 text-primary">
                    3. Datos Profesionales y Laborales
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-semibold">Categoría</span></label>
                        <input type="text" name="categoria" maxlength="100" value="<?= old('categoria', $docente->categoria) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Estado de Categoría</span></label>
                        <input type="text" name="estado_categoria" maxlength="100" value="<?= old('estado_categoria', $docente->estado_categoria) ?>" placeholder="Ej. BASE, INTERINATO" class="input input-bordered input-sm h-10 uppercase">
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-semibold">Número de Plaza 1</span></label>
                        <input type="text" name="num_plaza_1" maxlength="30" value="<?= old('num_plaza_1', $docente->num_plaza_1) ?>" class="input input-bordered input-sm h-10 font-mono uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Fecha Ingreso Plaza 1</span></label>
                        <input type="date" name="fec_ing_p1" value="<?= old('fec_ing_p1', $docente->fec_ing_p1) ?>" class="input input-bordered input-sm h-10">
                    </div>

                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-semibold">Número de Plaza 2 (Opcional)</span></label>
                        <input type="text" name="num_plaza_2" maxlength="30" value="<?= old('num_plaza_2', $docente->num_plaza_2) ?>" class="input input-bordered input-sm h-10 font-mono uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Fecha Ingreso Plaza 2</span></label>
                        <input type="date" name="fec_ing_p2" value="<?= old('fec_ing_p2', $docente->fec_ing_p2) ?>" class="input input-bordered input-sm h-10">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Clave ISSEMYM</span></label>
                        <input type="text" name="clave_issemym" maxlength="30" value="<?= old('clave_issemym', $docente->clave_issemym) ?>" class="input input-bordered input-sm h-10 font-mono uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Clave Servidor Público</span></label>
                        <input type="text" name="clave_sp" maxlength="50" value="<?= old('clave_sp', $docente->clave_sp) ?>" class="input input-bordered input-sm h-10 font-mono uppercase">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Años de Servicio</span></label>
                        <input type="text" name="anios_servicio" maxlength="2" value="<?= old('anios_servicio', $docente->anios_servicio) ?>" class="input input-bordered input-sm h-10 text-center font-mono">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Fecha Ingreso al GEM</span></label>
                        <input type="date" name="fec_gem" value="<?= old('fec_gem', $docente->fec_gem) ?>" class="input input-bordered input-sm h-10">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Fecha Ingreso a la Función</span></label>
                        <input type="date" name="fec_ing_funcion" value="<?= old('fec_ing_funcion', $docente->fec_ing_funcion) ?>" class="input input-bordered input-sm h-10">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Grado Máximo de Estudios</span></label>
                        <input type="text" name="grado_estudios" maxlength="50" value="<?= old('grado_estudios', $docente->grado_estudios) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>

                    <div class="form-control md:col-span-3">
                        <label class="label"><span class="label-text font-semibold">Preparación Inicial</span></label>
                        <input type="text" name="preparacion_inicial" maxlength="100" value="<?= old('preparacion_inicial', $docente->preparacion_inicial) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>

                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">¿Incorporado a Carrera Magisterial?</span></label>
                        <select name="inic_carr_mag" class="select select-bordered select-sm h-10">
                            <?php $cm = old('inic_carr_mag', $docente->inic_carr_mag); ?>
                            <option value="NO" <?= $cm === 'NO' ? 'selected' : '' ?>>NO</option>
                            <option value="SI" <?= $cm === 'SI' ? 'selected' : '' ?>>SÍ</option>
                        </select>
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Fecha Ingreso C.M.</span></label>
                        <input type="date" name="fec_cm" value="<?= old('fec_cm', $docente->fec_cm) ?>" class="input input-bordered input-sm h-10">
                    </div>
                    <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Número de Dictamen C.M.</span></label>
                        <input type="text" name="num_dic_cm" maxlength="100" value="<?= old('num_dic_cm', $docente->num_dic_cm) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>

                                        <div class="form-control">
                        <label class="label"><span class="label-text font-semibold">Nivel</span></label>
                        <input type="text" name="nivel" maxlength="50" value="<?= old('nivel', $docente->nivel) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>
                    <div class="form-control md:col-span-2">
                        <label class="label"><span class="label-text font-semibold">Vertiente</span></label>
                        <input type="text" name="vertiente" maxlength="50" value="<?= old('vertiente', $docente->vertiente) ?>" class="input input-bordered input-sm h-10 uppercase">
                    </div>
                </div>

                <div class="card-actions justify-end pt-6 mt-4 border-t border-base-200">
                    <button type="submit" class="btn btn-primary px-8 gap-2">
                        <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Guardar Expediente
                    </button>
                </div>
            </div>
        </div>
    </form>

    <!-- FORMULARIO 2: CAMBIO DE CONTRASEÑA -->
    <div id="seguridad" class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-6">
            <h2 class="card-title text-base border-b border-base-200 pb-2 mb-4 text-warning">
                Seguridad y Cambio de Contraseña
            </h2>

            <?php if (session()->getFlashdata('success_pass')): ?>
                <div role="alert" class="alert alert-success text-sm py-3 mb-4">
                    <span><?= esc(session()->getFlashdata('success_pass')) ?></span>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors_pass')): ?>
                <div role="alert" class="alert alert-error text-sm py-3 mb-4">
                    <ul class="list-disc list-inside">
                        <?php foreach (session()->getFlashdata('errors_pass') as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('docentes/mi-perfil/actualizar-password') ?>" method="post" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                <?= csrf_field() ?>

                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Contraseña Actual</span></label>
                    <input type="password" name="password_actual" class="input input-bordered input-sm h-10" required>
                </div>

                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Nueva Contraseña (mín. 6 caracteres)</span></label>
                    <input type="password" name="password_nueva" minlength="6" class="input input-bordered input-sm h-10" required>
                </div>

                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Confirmar Nueva Contraseña</span></label>
                    <input type="password" name="password_confirmar" minlength="6" class="input input-bordered input-sm h-10" required>
                </div>

                <div class="md:col-span-3 flex justify-end pt-2">
                    <button type="submit" class="btn btn-warning text-white gap-2">
                        <svg xmlns="http://w3.org" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                        </svg>
                        Actualizar Contraseña
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
<?= $this->endSection() ?>

