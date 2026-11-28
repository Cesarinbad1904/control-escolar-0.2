<?= $this->extend('layouts/main') ?>

<?= $this->section('contenido') ?>
<?php $idSesionActual = (int) session()->get('id_usuario_direccion'); ?>

<div class="container mx-auto px-4 py-6 max-w-6xl space-y-6">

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

    <?php if (session()->getFlashdata('errors')): ?>
        <div role="alert" class="alert alert-error shadow-sm">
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

    <!-- Encabezado -->
    <div class="card bg-base-100 shadow-sm border border-base-200">
        <div class="card-body p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-base-content">Usuarios de Dirección Escolar</h1>
                <p class="text-sm text-base-content/70 mt-1">
                    Administra las cuentas de acceso directivo y actualiza contraseñas de seguridad
                </p>
            </div>

            <button type="button" onclick="modal_nuevo_usuario.showModal()" class="btn btn-primary gap-2">
                <svg xmlns="http://w3.org" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Nuevo Usuario
            </button>
        </div>
    </div>

    <!-- Tabla de Usuarios Administrativos -->
    <div class="card bg-base-100 shadow-md border border-base-200 overflow-hidden">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra table-sm w-full">
                    <thead class="bg-base-200 text-base-content">
                        <tr>
                            <th>Nombre Completo</th>
                            <th>Cargo</th>
                            <th>Usuario</th>
                            <th>Correo Electrónico</th>
                            <th class="text-center">Estatus</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $u): ?>
                            <?php $esMismaSesion = ((int) $u->id_usuario === $idSesionActual); ?>
                            <tr class="hover">
                                <td class="font-semibold">
                                    <?= esc($u->nombre) ?>
                                    <?php if ($esMismaSesion): ?>
                                        <span class="badge badge-primary badge-xs ml-1 font-bold">Tú</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-xs font-medium text-base-content/80">
                                    <?= esc($u->cargo) ?>
                                </td>
                                <td class="font-mono text-xs font-bold text-primary">
                                    <?= esc($u->usuario) ?>
                                </td>
                                <td class="text-xs">
                                    <?= esc($u->email ?: '—') ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($u->activo === 'SI'): ?>
                                        <span class="badge badge-success text-white badge-sm font-semibold">ACTIVO</span>
                                    <?php else: ?>
                                        <span class="badge badge-error text-white badge-sm font-semibold">INACTIVO</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <!-- Editar Datos -->
                                        <button type="button"
                                                onclick="abrirModalEditarUsuario(<?= $u->id_usuario ?>, '<?= esc($u->nombre, 'js') ?>', '<?= esc($u->cargo, 'js') ?>', '<?= esc($u->email, 'js') ?>', '<?= esc($u->usuario, 'js') ?>', '<?= esc($u->activo, 'js') ?>', <?= $esMismaSesion ? 'true' : 'false' ?>)"
                                                class="btn btn-xs btn-outline btn-info">
                                            Editar
                                        </button>

                                        <!-- Cambiar Contraseña -->
                                        <button type="button"
                                                onclick="abrirModalPassUsuario(<?= $u->id_usuario ?>, '<?= esc($u->nombre, 'js') ?>', '<?= esc($u->usuario, 'js') ?>')"
                                                class="btn btn-xs btn-outline btn-warning">
                                            Contraseña
                                        </button>

                                        <!-- Eliminar (solo si no es el usuario conectado) -->
                                        <?php if (!$esMismaSesion): ?>
                                            <button type="button"
                                                    onclick="abrirModalEliminarUsuario(<?= $u->id_usuario ?>, '<?= esc($u->nombre, 'js') ?>', '<?= esc($u->usuario, 'js') ?>')"
                                                    class="btn btn-xs btn-outline btn-error">
                                                Eliminar
                                            </button>
                                        <?php else: ?>
                                            <span class="text-[11px] text-base-content/40 italic px-2">En uso</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL 1: NUEVO USUARIO -->
<dialog id="modal_nuevo_usuario" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg text-base-content">Nuevo Usuario de Dirección</h3>
        <p class="text-xs text-base-content/60 mt-1 mb-4">Crea una cuenta con acceso completo al panel de Dirección Escolar.</p>

        <form action="<?= base_url('direccion/usuarios/guardar') ?>" method="post" class="space-y-3">
            <?= csrf_field() ?>

            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Nombre Completo *</span></label>
                <input type="text" name="nombre" maxlength="80" placeholder="Ej. MTRO. CARLOS MENDOZA RUIZ" class="input input-bordered input-sm h-10 uppercase" required>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Cargo *</span></label>
                    <input type="text" name="cargo" maxlength="50" value="SUBDIRECTOR(A)" class="input input-bordered input-sm h-10 uppercase" required>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Correo Electrónico</span></label>
                    <input type="email" name="email" maxlength="80" placeholder="correo@escuela.edu.mx" class="input input-bordered input-sm h-10">
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Usuario de Acceso *</span></label>
                    <input type="text" name="usuario" maxlength="50" placeholder="Ej. cmendoza" class="input input-bordered input-sm h-10 lowercase" required>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Contraseña *</span></label>
                    <input type="password" name="password" minlength="6" placeholder="Mínimo 6 caracteres" class="input input-bordered input-sm h-10" required>
                </div>
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="modal_nuevo_usuario.close()">Cancelar</button>
                <button type="submit" class="btn btn-primary">Guardar Usuario</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>cerrar</button></form>
</dialog>

<!-- MODAL 2: EDITAR USUARIO -->
<dialog id="modal_editar_usuario" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg text-base-content">Editar Usuario Administrativo</h3>

        <form action="<?= base_url('direccion/usuarios/editar') ?>" method="post" class="space-y-3 mt-4">
            <?= csrf_field() ?>
            <input type="hidden" name="id_usuario" id="edit_u_id">

            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Nombre Completo *</span></label>
                <input type="text" name="nombre" id="edit_u_nombre" maxlength="80" class="input input-bordered input-sm h-10 uppercase" required>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Cargo *</span></label>
                    <input type="text" name="cargo" id="edit_u_cargo" maxlength="50" class="input input-bordered input-sm h-10 uppercase" required>
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Usuario de Acceso *</span></label>
                    <input type="text" name="usuario" id="edit_u_usuario" maxlength="50" class="input input-bordered input-sm h-10 lowercase" required>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Correo Electrónico</span></label>
                    <input type="email" name="email" id="edit_u_email" maxlength="80" class="input input-bordered input-sm h-10">
                </div>
                <div class="form-control">
                    <label class="label"><span class="label-text font-semibold">Estatus</span></label>
                    <select name="activo" id="edit_u_activo" class="select select-bordered select-sm h-10">
                        <option value="SI">ACTIVO</option>
                        <option value="NO">INACTIVO</option>
                    </select>
                </div>
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="modal_editar_usuario.close()">Cancelar</button>
                <button type="submit" class="btn btn-info text-white">Guardar Cambios</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>cerrar</button></form>
</dialog>

<!-- MODAL 3: CAMBIAR CONTRASEÑA -->
<dialog id="modal_password_usuario" class="modal">
    <div class="modal-box">
        <h3 class="font-bold text-lg text-base-content">Cambiar Contraseña</h3>
        <p id="pass_u_nombre" class="text-sm text-warning font-semibold mt-1"></p>
        <p id="pass_u_usuario" class="text-xs font-mono text-base-content/60 mb-4"></p>

        <form action="<?= base_url('direccion/usuarios/password') ?>" method="post" class="space-y-3">
            <?= csrf_field() ?>
            <input type="hidden" name="id_usuario" id="pass_u_id">

            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Nueva Contraseña (mín. 6 caracteres)</span></label>
                <input type="password" name="nueva_password" minlength="6" class="input input-bordered input-sm h-10" required>
            </div>

            <div class="form-control">
                <label class="label"><span class="label-text font-semibold">Confirmar Nueva Contraseña</span></label>
                <input type="password" name="confirmar_password" minlength="6" class="input input-bordered input-sm h-10" required>
            </div>

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="modal_password_usuario.close()">Cancelar</button>
                <button type="submit" class="btn btn-warning text-white">Actualizar Contraseña</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>cerrar</button></form>
</dialog>

<!-- MODAL 4: ELIMINAR USUARIO -->
<dialog id="modal_eliminar_usuario" class="modal">
    <div class="modal-box border-t-4 border-error">
        <h3 class="font-bold text-lg text-error">Eliminar Usuario Administrativo</h3>
        <p class="text-sm text-base-content/80 mt-2">¿Confirmas que deseas eliminar esta cuenta de acceso?</p>

        <div class="bg-base-200/70 p-3 rounded-lg my-3 border border-base-300">
            <p id="elim_u_nombre" class="font-bold text-base-content"></p>
            <p id="elim_u_usuario" class="font-mono text-xs text-base-content/70 mt-0.5"></p>
        </div>

        <form action="<?= base_url('direccion/usuarios/eliminar') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_usuario" id="elim_u_id">

            <div class="modal-action">
                <button type="button" class="btn btn-ghost" onclick="modal_eliminar_usuario.close()">Cancelar</button>
                <button type="submit" class="btn btn-error text-white">Sí, Eliminar</button>
            </div>
        </form>
    </div>
    <form method="dialog" class="modal-backdrop"><button>cerrar</button></form>
</dialog>

<script>
function abrirModalEditarUsuario(id, nombre, cargo, email, usuario, activo, esMismaSesion) {
    document.getElementById('edit_u_id').value      = id;
    document.getElementById('edit_u_nombre').value  = nombre;
    document.getElementById('edit_u_cargo').value   = cargo;
    document.getElementById('edit_u_email').value   = email;
    document.getElementById('edit_u_usuario').value = usuario;

    const selectActivo = document.getElementById('edit_u_activo');
    selectActivo.value    = activo;
    selectActivo.disabled = esMismaSesion; // Evita desactivarse a sí mismo desde la UI

    document.getElementById('modal_editar_usuario').showModal();
}

function abrirModalPassUsuario(id, nombre, usuario) {
    document.getElementById('pass_u_id').value          = id;
    document.getElementById('pass_u_nombre').textContent  = nombre;
    document.getElementById('pass_u_usuario').textContent = 'Usuario: ' + usuario;
    document.getElementById('modal_password_usuario').showModal();
}

function abrirModalEliminarUsuario(id, nombre, usuario) {
    document.getElementById('elim_u_id').value          = id;
    document.getElementById('elim_u_nombre').textContent  = nombre;
    document.getElementById('elim_u_usuario').textContent = 'Usuario: ' + usuario;
    document.getElementById('modal_eliminar_usuario').showModal();
}
</script>
<?= $this->endSection() ?>

