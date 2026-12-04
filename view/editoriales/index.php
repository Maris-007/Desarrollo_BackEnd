<?php
$editoriales = $editoriales ?? [];
$editorialEditar = $editorialEditar ?? null;
require_once dirname(__DIR__) . '/layout/header.php';
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="h6 mb-0"><?= $editorialEditar ? 'Editar Editorial' : 'Nueva Editorial' ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?route=editoriales&action=<?= $editorialEditar ? 'editar' : 'crear' ?>">
                    <?php if ($editorialEditar): ?>
                        <input type="hidden" name="id" value="<?= $editorialEditar->getId() ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small">Nombre de la editorial</label>
                        <input type="text" name="nombre" class="form-control form-control-sm" value="<?= htmlspecialchars($editorialEditar ? $editorialEditar->getNombre() : '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">País</label>
                        <input type="text" name="pais" class="form-control form-control-sm" value="<?= htmlspecialchars($editorialEditar ? $editorialEditar->getPais() : '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Sitio Web</label>
                        <input type="url" name="sitio_web" class="form-control form-control-sm" placeholder="https://..." value="<?= htmlspecialchars($editorialEditar ? $editorialEditar->getSitioWeb() : '') ?>">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm"><?= $editorialEditar ? 'Actualizar Editorial' : 'Guardar Editorial' ?></button>
                        <?php if ($editorialEditar): ?>
                            <a href="index.php?route=editoriales" class="btn btn-outline-secondary btn-sm">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Editoriales Registradas</h2>
                <span class="badge bg-secondary"><?= count($editoriales) ?> registros</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>País</th>
                            <th>Sitio Web</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($editoriales as $ed): ?>
                            <tr>
                                <td class="text-muted"><?= $ed->getId() ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($ed->getNombre()) ?></td>
                                <td><?= htmlspecialchars($ed->getPais()) ?></td>
                                <td class="text-muted"><?= htmlspecialchars($ed->getSitioWeb() ?: 'N/A') ?></td>
                                <td class="text-end">
                                    <a href="index.php?route=editoriales&action=editar_form&id=<?= $ed->getId() ?>" class="btn btn-outline-primary btn-sm">Editar</a>
                                    <form method="POST" action="index.php?route=editoriales&action=eliminar" class="d-inline" onsubmit="return confirm('¿Eliminar esta editorial?');">
                                        <input type="hidden" name="id" value="<?= $ed->getId() ?>">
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