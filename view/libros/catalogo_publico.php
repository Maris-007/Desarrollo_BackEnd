<?php
$libros = $libros ?? [];
require_once dirname(__DIR__) . '/layout/header.php';
?>

<div class="bg-white border rounded-3 p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="h4 mb-1">Catálogo Público de Libros</h1>
            <p class="text-muted small mb-0">Consulta de disponibilidad del acervo bibliográfico.</p>
        </div>
        <a href="index.php?route=home" class="btn btn-outline-secondary btn-sm">Volver al Inicio</a>
    </div>

    <?php if (empty($libros)): ?>
        <div class="alert alert-info mb-0">No hay libros registrados en el catálogo actualmente.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ISBN</th>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Categoría</th>
                        <th>Año</th>
                        <th>Disponibilidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($libros as $libro): ?>
                        <tr>
                            <td><small class="text-muted"><?= htmlspecialchars($libro->getIsbn()) ?></small></td>
                            <td class="fw-semibold"><?= htmlspecialchars($libro->getTitulo()) ?></td>
                            <td><?= htmlspecialchars($libro->getAutor()) ?></td>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($libro->getCategoriaNombre()) ?></span></td>
                            <td><?= $libro->getAnioPublicacion() ?></td>
                            <td>
                                <?php if ($libro->getDisponibles() > 0): ?>
                                    <span class="badge bg-success"><?= $libro->getDisponibles() ?> disponibles</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Agotado</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once dirname(__DIR__) . '/layout/footer.php'; ?>