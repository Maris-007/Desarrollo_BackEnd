<?php
$prestamos = $prestamos ?? [];
$libros = $libros ?? [];
$prestamoEditar = $prestamoEditar ?? null;
require_once dirname(__DIR__) . '/layout/header.php';
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="h6 mb-0"><?= $prestamoEditar ? 'Editar Préstamo' : 'Nuevo Préstamo' ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?route=prestamos&action=<?= $prestamoEditar ? 'editar' : 'crear' ?>">
                    <?php if ($prestamoEditar): ?>
                        <input type="hidden" name="id" value="<?= $prestamoEditar->getId() ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label small">Libro</label>
                        <select name="libro_id" class="form-select form-select-sm" required>
                            <option value="">Selecciona un libro...</option>
                            <?php foreach ($libros as $lib): ?>
                                <option value="<?= $lib->getId() ?>" <?= ($prestamoEditar && $prestamoEditar->getLibroId() === $lib->getId()) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($lib->getTitulo()) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Nombre del Alumno</label>
                        <input type="text" name="nombre_alumno" class="form-control form-control-sm" value="<?= htmlspecialchars($prestamoEditar ? $prestamoEditar->getNombreAlumno() : '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Matrícula</label>
                        <input type="text" name="matricula" class="form-control form-control-sm" value="<?= htmlspecialchars($prestamoEditar ? $prestamoEditar->getMatricula() : '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Fecha de Préstamo</label>
                        <input type="date" name="fecha_prestamo" class="form-control form-control-sm" value="<?= htmlspecialchars($prestamoEditar ? $prestamoEditar->getFechaPrestamo() : date('Y-m-d')) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Estado</label>
                        <select name="estado" class="form-select form-select-sm">
                            <option value="Activo" <?= ($prestamoEditar && $prestamoEditar->getEstado() === 'Activo') ? 'selected' : '' ?>>Activo</option>
                            <option value="Devuelto" <?= ($prestamoEditar && $prestamoEditar->getEstado() === 'Devuelto') ? 'selected' : '' ?>>Devuelto</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm"><?= $prestamoEditar ? 'Actualizar Préstamo' : 'Registrar Préstamo' ?></button>
                        <?php if ($prestamoEditar): ?>
                            <a href="index.php?route=prestamos" class="btn btn-outline-secondary btn-sm">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Préstamos Registrados</h2>
                <span class="badge bg-secondary"><?= count($prestamos) ?> registros</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Libro</th>
                            <th>Alumno</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($prestamos as $pres): ?>
                            <tr>
                                <td class="text-muted"><?= $pres->getId() ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($pres->getLibroTitulo()) ?></td>
                                <td>
                                    <?= htmlspecialchars($pres->getNombreAlumno()) ?><br>
                                    <span class="text-muted"><?= htmlspecialchars($pres->getMatricula()) ?></span>
                                </td>
                                <td><?= htmlspecialchars($pres->getFechaPrestamo()) ?></td>
                                <td>
                                    <span class="badge <?= $pres->getEstado() === 'Activo' ? 'bg-warning text-dark' : 'bg-success' ?>">
                                        <?= htmlspecialchars($pres->getEstado()) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="index.php?route=prestamos&action=editar_form&id=<?= $pres->getId() ?>" class="btn btn-outline-primary btn-sm">Editar</a>
                                    <form method="POST" action="index.php?route=prestamos&action=eliminar" class="d-inline" onsubmit="return confirm('¿Eliminar este préstamo?');">
                                        <input type="hidden" name="id" value="<?= $pres->getId() ?>">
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