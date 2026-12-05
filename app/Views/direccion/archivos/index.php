<?= $this->extend('layouts/main') ?>
<?= $this->section('contenido') ?>

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-bold"><?= esc($titulo) ?></h1>

        <form method="get" action="<?= site_url('direccion/archivos') ?>" class="flex items-center gap-2">
            <select name="estado" class="select select-bordered select-sm">
                <option value="">Todos los estados</option>
                <option value="pendiente" <?= $estadoFiltro === 'pendiente' ? 'selected' : '' ?>>Pendientes</option>
                <option value="revisado" <?= $estadoFiltro === 'revisado' ? 'selected' : '' ?>>Revisados</option>
            </select>
            <button type="submit" class="btn btn-sm btn-neutral">Filtrar</button>
        </form>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><span><?= esc(session()->getFlashdata('success')) ?></span></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><span><?= esc(session()->getFlashdata('error')) ?></span></div>
    <?php endif; ?>

    <div class="card bg-base-100 shadow">
        <div class="card-body">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead>
                        <tr>
                            <th>Docente</th>
                            <th>Grado / Grupo</th>
                            <th>Título / Descripción</th>
                            <th>Archivo</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($archivos)): ?>
                            <tr><td colspan="7" class="text-center">No hay archivos compartidos para este filtro.</td></tr>
                        <?php else: ?>
                            <?php foreach ($archivos as $item): ?>
                                <tr>
                                    <td><?= esc($item->docente_nombre ?? 'Docente #' . $item->id_docente) ?></td>
                                    <td><?= esc(trim(($item->grado ?? '') . ' ' . ($item->grupo ?? '')) ?: '-') ?></td>
                                    <td>
                                        <div class="font-semibold"><?= esc($item->titulo) ?></div>
                                        <?php if ($item->descripcion): ?>
                                            <div class="text-xs opacity-70"><?= esc($item->descripcion) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= esc($item->nombre_original) ?>
                                        <span class="text-xs opacity-60">(<?= number_format($item->tamano_bytes / 1024, 1) ?> KB)</span>
                                    </td>
                                    <td>
                                        <?php if ($item->estado === 'revisado'): ?>
                                            <span class="badge badge-success">Revisado</span>
                                            <?php if ($item->revisado_at): ?>
                                                <div class="text-[11px] opacity-60 mt-1"><?= esc($item->revisado_at) ?></div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="badge badge-warning">Pendiente</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= esc($item->created_at) ?></td>
                                    <td class="flex flex-wrap gap-2">
                                        <a href="<?= site_url('direccion/archivos/descargar/' . $item->id_archivo) ?>" class="btn btn-xs btn-primary">
                                            Descargar
                                        </a>

                                        <form action="<?= site_url('direccion/archivos/marcar-revisado/' . $item->id_archivo) ?>" method="post">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-xs <?= $item->estado === 'revisado' ? 'btn-ghost' : 'btn-success btn-outline' ?>">
                                                <?= $item->estado === 'revisado' ? 'Marcar pendiente' : 'Marcar revisado' ?>
                                            </button>
                                        </form>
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