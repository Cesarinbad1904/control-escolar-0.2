<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>

<?php helper('grupos'); ?>

<div class="container mx-auto px-4 py-6 max-w-7xl">

    <!-- Alertas -->
    <?php if (session()->getFlashdata('success')): ?>
        <div role="alert" class="alert alert-success shadow-sm mb-6">
            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current shrink-0 h-6 w-6" fill="none" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span><?= esc(session()->getFlashdata('success')) ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div role="alert" class="alert alert-error shadow-sm mb-6">
            <span><?= esc(session()->getFlashdata('error')) ?></span>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div role="alert" class="alert alert-error shadow-sm mb-6">
            <div>
                <h3 class="font-bold">Revisa los siguientes datos:</h3>
                <ul class="list-disc list-inside text-sm mt-1">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- Encabezado y Buscador -->
    <div class="card bg-base-100 shadow-sm border border-base-200 mb-6">
        <div class="card-body p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-base-content">Plantilla Docente</h1>
                    <p class="text-sm text-base-content/70">Gestión de cuentas de acceso, asignación de grupos y expedientes laborales</p>
                </div>

                <?php if(session()->get('direccion_usuario') === 'root' || session()->get('direccion_usuario') === 'admin'): ?> 
                <button type="button" onclick="modal_nuevo_docente.showModal()" class="btn btn-primary gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                    Nuevo Docente
                </button>
                <?php endif; ?>

            </div>

            <div class="divider my-2"></div>

            <form action="<?= base_url('direccion/docentes') ?>" method="get" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="join flex-1 max-w-xl">
                    <input type="text" name="q" value="<?= esc($busqueda ?? '') ?>" placeholder="Buscar por nombre, usuario o CURP..." class="input input-bordered join-item w-full" />
                    <button type="submit" class="btn btn-neutral join-item">Buscar</button>
                </div>
                <?php if (!empty($busqueda)): ?>
                    <a href="<?= base_url('direccion/docentes') ?>" class="btn btn-ghost btn-sm text-error">Limpiar</a>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Tabla de Docentes -->
    <div class="card bg-base-100 shadow-md border border-base-200 overflow-hidden">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full">
                    <thead class="bg-base-200 text-base-content">
                        <tr>
                            <th>Nombre del Docente</th>
                            <th>Usuario</th>
                            <th class="text-center">Grupo Asignado</th>
                            <th class="text-center">Salón</th>
                            <th>Teléfono Cel.</th>
                            <th class="text-center">Estatus</th>
                            <th class="text-center">Acciones</th>
                            
                            <?php if(session()->get('direccion_usuario') === 'root' || session()->get('direccion_usuario') === 'admin'): ?> 
                            <th class="text-center">Eliminar</th>
                            <?php endif; ?>

                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($docentes)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-8 text-base-content/60">
                                    No se encontraron docentes registrados.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($docentes as $doc): ?>
                                <?php $grupoDocNorm = normalizar_grupo($doc->grupo); ?>
                                <tr class="hover">
                                    <td class="font-semibold">
                                        <?= esc($doc->nombre) ?>
                                        <?php if (!empty($doc->curp)): ?>
                                            <span class="block font-mono text-[11px] font-normal text-base-content/60"><?= esc($doc->curp) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="font-mono text-xs font-bold text-primary">
                                        <?= esc($doc->usuario) ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if (!empty($doc->grado) && $grupoDocNorm !== GRUPO_SIN_ASIGNAR): ?>
                                            <span class="badge badge-primary badge-outline font-bold">
                                                <?= esc($doc->grado) ?>° "<?= esc($grupoDocNorm) ?>"
                                            </span>
                                        <?php else: ?>
                                            <span class="text-xs text-base-content/40 italic">Sin asignar</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center font-semibold">
                                        <?= esc($doc->salon ?: '—') ?>
                                    </td>
                                    <td class="font-mono text-xs">
                                        <?= esc($doc->tel_cel ?: 'No capturado') ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($doc->activo === 'SI'): ?>
                                            <span class="badge badge-success text-white badge-sm font-semibold">ACTIVO</span>
                                        <?php else: ?>
                                            <span class="badge badge-error text-white badge-sm font-semibold">INACTIVO</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <!-- Ver Expediente Completo -->
                                            <a href="<?= base_url('direccion/docentes/ver/' . $doc->id_docente) ?>" class="btn btn-xs btn-outline btn-neutral" title="Ver expediente completo">
                                                Expediente
                                            </a>

                                            <!-- Asignar Usuario/Grado/Grupo/Estatus -->
                                            <?php if(session()->get('direccion_usuario') === 'root' || session()->get('direccion_usuario') === 'admin'): ?> 
                                            <button type="button"
                                                    onclick="abrirModalAsignacion(<?= $doc->id_docente ?>, '<?= esc($doc->nombre, 'js') ?>', '<?= esc($doc->usuario, 'js') ?>', '<?= esc($doc->grado, 'js') ?>', '<?= esc($grupoDocNorm, 'js') ?>', '<?= esc($doc->salon, 'js') ?>', '<?= esc($doc->activo, 'js') ?>')"
                                                    class="btn btn-xs btn-outline btn-info"
                                                    title="Editar usuario, grupo o estatus">
                                                Asignar
                                            </button>

                                            <!-- Restablecer Contraseña -->
                                            <button type="button"
                                                    onclick="abrirModalPassword(<?= $doc->id_docente ?>, '<?= esc($doc->nombre, 'js') ?>', '<?= esc($doc->usuario, 'js') ?>')"
                                                    class="btn btn-xs btn-outline btn-warning"
                                                    title="Restablecer contraseña">
                                                Clave
                                            </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>

                                    <!-- Columna Eliminar -->
                                    <?php if(session()->get('direccion_usuario') === 'root' || session()->get('direccion_usuario') === 'admin'): ?> 
                                    <td class="text-center">
                                        <button type="button"
                                                onclick="abrirModalEliminarDocente(<?= $doc->id_docente ?>, '<?= esc($doc->nombre, 'js') ?>', '<?= esc($doc->usuario, 'js') ?>')"
                                                class="btn btn-xs btn-outline btn-error gap-1"
                                                title="Eliminar docente de la plantilla">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Eliminar
                                        </button>
                                    </td>
                                    <?php endif; ?>

                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 1: NUEVO DOCENTE -->
<dialog id="modal_nuevo_docente" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg text-base-content">Registrar Nuevo Docente</h3>
        <p class="text-xs text-base-content/60 mt-1 mb-4">Crea las credenciales iniciales; el docente podrá llenar su expediente al iniciar sesión.</p>

        <form action="<?= base_url('direccion/docentes/guardar') ?>" method="post" class="space-y-3">
            <?= csrf_field() ?>

            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Nombre Completo *</span></label>
                <input type="text" name="nombre" maxlength="50" placeholder="Ej. MARÍA ELENA PÉREZ LÓPEZ" class="input input-bordered input-sm h-10 uppercase" required>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Usuario de Acceso *</span></label>
                    <input type="text" name="usuario" maxlength="50" placeholder="Ej. mperez" class="input input-bordered input-sm h-10 lowercase" required>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Contraseña Inicial *</span></label>
                    <input type="text" name="password" minlength="6" value="123456" class="input input-bordered input-sm h-10 font-mono" required>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Grado</span></label>
                    <select name="grado" class="select select-bordered select-sm h-10">
                        <option value="">Sin asignar</option>
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>"><?= $g ?>°</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Grupo</span></label>
                    <select name="grupo" class="select select-bordered select-sm h-10">
                        <?= opciones_grupo_select(GRUPO_SIN_ASIGNAR, null, true, 'Sin asignar') ?>
                    </select>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Salón</span></label>
                    <input type="text" name="salon" maxlength="2" placeholder="Ej. 04" class="input input-bordered input-sm h-10 uppercase text-center">
                </div>
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="modal_nuevo_docente.close()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Docente</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>cerrar</button></form>
</dialog>

<!-- MODAL 2: EDITAR ASIGNACIÓN Y ESTATUS -->
<dialog id="modal_asignacion_docente" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg text-base-content">Asignación de Grupo y Estatus</h3>
        <p id="asig_nombre" class="text-sm text-primary font-semibold mt-1 mb-4"></p>

        <form action="<?= base_url('direccion/docentes/asignacion') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id_docente" id="asig_id_docente">

            <div class="form-control">
                <label class="label" for="asig_usuario">
                    <span class="label-text font-semibold">Usuario de Acceso *</span>
                </label>
                <input type="text" name="usuario" id="asig_usuario" minlength="4" maxlength="50" class="input input-bordered input-sm h-10 font-mono lowercase" required>
            </div>

            <div class="grid grid-cols-3 gap-3">
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Grado</span></label>
                    <select name="grado" id="asig_grado" class="select select-bordered select-sm h-10">
                        <option value="">Sin asignar</option>
                        <?php for ($g = 1; $g <= 6; $g++): ?>
                            <option value="<?= $g ?>"><?= $g ?>°</option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Grupo</span></label>
                    <select name="grupo" id="asig_grupo" class="select select-bordered select-sm h-10">
                        <?= opciones_grupo_select(null, null, true, 'Sin asignar') ?>
                    </select>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Salón</span></label>
                    <input type="text" name="salon" id="asig_salon" maxlength="2" class="input input-bordered input-sm h-10 uppercase text-center">
                </div>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Estatus de Acceso</span></label>
                <select name="activo" id="asig_activo" class="select select-bordered select-sm h-10">
                    <option value="SI">ACTIVO (Puede iniciar sesión)</option>
                    <option value="NO">INACTIVO (Acceso bloqueado)</option>
                </select>
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="modal_asignacion_docente.close()">Cancelar</button>
                <button type="submit" class="btn btn-info text-white">Actualizar Asignación</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>cerrar</button></form>
</dialog>

<!-- MODAL 3: RESTABLECER CONTRASEÑA -->
<dialog id="modal_password_docente" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg text-base-content">Restablecer Contraseña</h3>
        <p id="pass_nombre" class="text-sm text-warning font-semibold mt-1"></p>
        <p id="pass_usuario" class="text-xs font-mono text-base-content/60 mb-4"></p>

        <form action="<?= base_url('direccion/docentes/password') ?>" method="post" class="space-y-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id_docente" id="pass_id_docente">

            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Nueva Contraseña (mín. 6 caracteres)</span></label>
                <input type="text" name="nueva_password" minlength="6" placeholder="Escribe la nueva clave..." class="input input-bordered input-sm h-10 font-mono" required>
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="modal_password_docente.close()">Cancelar</button>
                <button type="submit" class="btn btn-warning text-white">Cambiar Contraseña</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>cerrar</button></form>
</dialog>

<!-- MODAL 4: CONFIRMAR ELIMINACIÓN DE DOCENTE -->
<dialog id="modal_eliminar_docente" class="modal">
    <div class="modal-box border-t-4 border-error">
        <div class="flex items-center gap-3 text-error mb-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <h3 class="font-bold text-lg">Confirmar Eliminación</h3>
        </div>
        
        <p class="text-sm text-base-content/80 mt-2">
            ¿Estás seguro de que deseas eliminar permanentemente de la plantilla al siguiente docente?
        </p>

        <div class="bg-base-200/70 p-3 rounded-lg my-3 border border-base-300">
            <p id="elim_doc_nombre" class="font-bold text-base-content"></p>
            <p id="elim_doc_usuario" class="font-mono text-xs text-base-content/70 mt-0.5"></p>
        </div>

        <p class="text-xs text-base-content/60">
            Se eliminará su cuenta de acceso y todo su expediente laboral registrado. Si solo deseas suspender su acceso temporalmente, usa la opción <strong>Asignar → Inactivo</strong>.
        </p>

        <form action="<?= base_url('direccion/docentes/eliminar') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_docente" id="elim_doc_id">

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="modal_eliminar_docente.close()">Cancelar</button>
                <button type="submit" class="btn btn-error text-white">Sí, Eliminar Docente</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>cerrar</button></form>
</dialog>

<script>
function abrirModalEliminarDocente(id, nombre, usuario) {
    document.getElementById('elim_doc_id').value = id;
    document.getElementById('elim_doc_nombre').textContent = nombre;
    document.getElementById('elim_doc_usuario').textContent = 'Usuario: ' + usuario;
    document.getElementById('modal_eliminar_docente').showModal();
}

function abrirModalAsignacion(id, nombre, usuario, grado, grupo, salon, activo) {
    document.getElementById('asig_id_docente').value = id;
    document.getElementById('asig_nombre').textContent = nombre;
    document.getElementById('asig_usuario').value = usuario || '';
    document.getElementById('asig_grado').value  = grado || '';

    const grupoRaw = (grupo || '').trim();
    const grupoNormalizado = (grupoRaw === '' || grupoRaw.toLowerCase() === 'sin asignar')
        ? 'sin asignar'
        : grupoRaw.toUpperCase();

    document.getElementById('asig_grupo').value  = grupoNormalizado;
    document.getElementById('asig_salon').value  = salon || '';
    document.getElementById('asig_activo').value = activo || 'SI';
    document.getElementById('modal_asignacion_docente').showModal();
}

function abrirModalPassword(id, nombre, usuario) {
    document.getElementById('pass_id_docente').value = id;
    document.getElementById('pass_nombre').textContent = nombre;
    document.getElementById('pass_usuario').textContent = 'Usuario: ' + usuario;
    document.getElementById('modal_password_docente').showModal();
}
</script>
<?= $this->endSection() ?>