<?php
$libros = $libros ?? [];
$categorias = $categorias ?? [];
$libroEditar = $libroEditar ?? null;
require_once dirname(__DIR__) . '/layout/header.php';
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="h6 mb-0"><?= $libroEditar ? 'Editar Libro' : 'Registrar Nuevo Libro' ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?route=libros&action=<?= $libroEditar ? 'editar' : 'crear' ?>">
                    <?php if ($libroEditar): ?>
                        <input type="hidden" name="id" value="<?= $libroEditar->getId() ?>">
                    <?php endif; ?>

                    <div class="mb-2">
                        <label class="form-label small">ISBN</label>
                        <input type="text" name="isbn" class="form-control form-control-sm" value="<?= htmlspecialchars($libroEditar ? $libroEditar->getIsbn() : '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Título</label>
                        <input type="text" name="titulo" class="form-control form-control-sm" value="<?= htmlspecialchars($libroEditar ? $libroEditar->getTitulo() : '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Autor</label>
                        <input type="text" name="autor" class="form-control form-control-sm" value="<?= htmlspecialchars($libroEditar ? $libroEditar->getAutor() : '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Año de publicación</label>
                        <input type="number" name="anio_publicacion" class="form-control form-control-sm" value="<?= $libroEditar ? $libroEditar->getAnioPublicacion() : date('Y') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Ejemplares disponibles</label>
                        <input type="number" name="disponibles" class="form-control form-control-sm" min="0" value="<?= $libroEditar ? $libroEditar->getDisponibles() : 1 ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Categoría</label>
                        <select name="categoria_id" class="form-select form-select-sm" required>
                            <option value="">Selecciona una categoría...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat->getId() ?>" <?= ($libroEditar && $libroEditar->getCategoriaId() == $cat->getId()) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat->getNombre()) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm"><?= $libroEditar ? 'Actualizar Libro' : 'Guardar Libro' ?></button>
                        <?php if ($libroEditar): ?>
                            <a href="index.php?route=libros" class="btn btn-outline-secondary btn-sm">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Inventario de Libros</h2>
                <span class="badge bg-secondary"><?= count($libros) ?> registros</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>ISBN</th>
                            <th>Título / Autor</th>
                            <th>Categoría</th>
                            <th>Disp.</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($libros as $libro): ?>
                            <tr>
                                <td class="text-muted"><?= htmlspecialchars($libro->getIsbn()) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= htmlspecialchars($libro->getTitulo()) ?></div>
                                    <div class="text-muted"><?= htmlspecialchars($libro->getAutor()) ?> (<?= $libro->getAnioPublicacion() ?>)</div>
                                </td>
                                <td><span class="badge bg-info text-dark"><?= htmlspecialchars($libro->getCategoriaNombre()) ?></span></td>
                                <td><?= $libro->getDisponibles() ?></td>
                                <td class="text-end">
                                    <a href="index.php?route=libros&action=editar_form&id=<?= $libro->getId() ?>" class="btn btn-outline-primary btn-sm">Editar</a>
                                    <form method="POST" action="index.php?route=libros&action=eliminar" class="d-inline" onsubmit="return confirm('¿Eliminar este libro?');">
                                        <input type="hidden" name="id" value="<?= $libro->getId() ?>">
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