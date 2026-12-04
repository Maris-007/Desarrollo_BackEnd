<?php
$categorias = $categorias ?? [];
$categoriaEditar = $categoriaEditar ?? null;
require_once dirname(__DIR__) . '/layout/header.php';
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="h6 mb-0"><?= $categoriaEditar ? 'Editar Categoría' : 'Nueva Categoría' ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?route=categorias&action=<?= $categoriaEditar ? 'editar' : 'crear' ?>">
                    <?php if ($categoriaEditar): ?>
                        <input type="hidden" name="id" value="<?= $categoriaEditar->getId() ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small">Nombre de la categoría</label>
                        <input type="text" name="nombre" class="form-control form-control-sm" value="<?= htmlspecialchars($categoriaEditar ? $categoriaEditar->getNombre() : '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Descripción</label>
                        <textarea name="descripcion" class="form-control form-control-sm" rows="3"><?= htmlspecialchars($categoriaEditar ? $categoriaEditar->getDescripcion() : '') ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm"><?= $categoriaEditar ? 'Actualizar Categoría' : 'Guardar Categoría' ?></button>
                        <?php if ($categoriaEditar): ?>
                            <a href="index.php?route=categorias" class="btn btn-outline-secondary btn-sm">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Categorías Registradas</h2>
                <span class="badge bg-secondary"><?= count($categorias) ?> registros</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categorias as $cat): ?>
                            <tr>
                                <td class="text-muted"><?= $cat->getId() ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($cat->getNombre()) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($cat->getDescripcion() ?: 'Sin descripción') ?></td>
                                <td class="text-end">
                                    <a href="index.php?route=categorias&action=editar_form&id=<?= $cat->getId() ?>" class="btn btn-outline-primary btn-sm">Editar</a>
                                    <form method="POST" action="index.php?route=categorias&action=eliminar" class="d-inline" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                        <input type="hidden" name="id" value="<?= $cat->getId() ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layout/footer.php'; ?>