<?= $this->extend('layouts/docente') ?>
<?= $this->section('content') ?>


<div class="container mx-auto px-4 py-6 max-w-7xl">
        <div class="space-y-6">
            <h1 class="text-2xl font-bold"><?= esc($titulo) ?></h1>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><span><?= esc(session()->getFlashdata('success')) ?></span></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><span><?= esc(session()->getFlashdata('error')) ?></span></div>
            <?php endif; ?>

            <?php if ($errors = session()->getFlashdata('errors')): ?>
                <div class="alert alert-error">
                    <ul class="list-disc pl-5">
                        <?php foreach ($errors as $err): ?>
                            <li><?= esc($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card bg-base-100 shadow">
                <div class="card-body">
                    <h2 class="card-title text-lg">Subir nuevo archivo</h2>
                    <form action="<?= site_url('docentes/archivos/subir') ?>" method="post" enctype="multipart/form-data" class="space-y-4">
                        <?= csrf_field() ?>

                        <div class="form-control">
                            <label class="label"><span class="label-text">Título / Asunto *</span></label>
                            <input type="text" name="titulo" value="<?= old('titulo') ?>" class="input input-bordered w-full" required>
                        </div>

                        <div class="form-control">
                            <label class="label"><span class="label-text">Descripción (opcional)</span></label>
                            <input type="text" name="descripcion" value="<?= old('descripcion') ?>" class="input input-bordered w-full">
                        </div>

                        <div class="form-control">
                            <label class="label"><span class="label-text">Archivo (PDF, Office, imágenes o ZIP — máx. 5 MB) *</span></label>
                            <input type="file" name="archivo" class="file-input file-input-bordered w-full" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Enviar a Dirección</button>
                    </form>
                </div>
            </div>

            <div class="card bg-base-100 shadow">
                <div class="card-body">
                    <h2 class="card-title text-lg">Archivos enviados</h2>
                    <div class="overflow-x-auto">
                        <table class="table table-zebra w-full">
                            <thead>
                                <tr>
                                    <th>Título</th>
                                    <th>Archivo</th>
                                    <th>Tamaño</th>
                                    <th>Estado</th>
                                    <th>Fecha</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($archivos)): ?>
                                    <tr><td colspan="6" class="text-center">Aún no has compartido archivos.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($archivos as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="font-semibold"><?= esc($item->titulo) ?></div>
                                                <?php if ($item->descripcion): ?>
                                                    <div class="text-xs opacity-70"><?= esc($item->descripcion) ?></div>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= esc($item->nombre_original) ?></td>
                                            <td><?= number_format($item->tamano_bytes / 1024, 1) ?> KB</td>
                                            <td>
                                                <?php if ($item->estado === 'revisado'): ?>
                                                    <span class="badge badge-success">Revisado</span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning">Pendiente</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= esc($item->created_at) ?></td>
                                            <td>
                                                <?php if ($item->estado === 'pendiente'): ?>
                                                    <form action="<?= site_url('docentes/archivos/eliminar/' . $item->id_archivo) ?>" method="post" onsubmit="return confirm('¿Deseas eliminar este archivo?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-xs btn-error btn-outline">Eliminar</button>
                                                    </form>
                                                <?php else: ?>
                                                    <span class="text-xs opacity-60">Bloqueado</span>
                                                <?php endif; ?>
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
    </div>

<?= $this->endSection() ?>