<?php
$usuarios = $usuarios ?? [];
$usuarioEditar = $usuarioEditar ?? null;
require_once dirname(__DIR__) . '/layout/header.php';
?>

<div class="row g-4">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h2 class="h6 mb-0"><?= $usuarioEditar ? 'Editar Usuario' : 'Registrar Nuevo Usuario' ?></h2>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?route=usuarios&action=<?= $usuarioEditar ? 'editar' : 'crear' ?>">
                    <?php if ($usuarioEditar): ?>
                        <input type="hidden" name="id" value="<?= $usuarioEditar->getId() ?>">
                    <?php endif; ?>

                    <div class="mb-2">
                        <label class="form-label small">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control form-control-sm" value="<?= htmlspecialchars($usuarioEditar ? $usuarioEditar->getNombre() : '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Correo electrónico</label>
                        <input type="email" name="email" class="form-control form-control-sm" value="<?= htmlspecialchars($usuarioEditar ? $usuarioEditar->getEmail() : '') ?>" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Rol</label>
                        <select name="rol" class="form-select form-select-sm" required>
                            <option value="Bibliotecario" <?= ($usuarioEditar && $usuarioEditar->getRol() === 'Bibliotecario') ? 'selected' : '' ?>>Bibliotecario</option>
                            <option value="Admin" <?= ($usuarioEditar && $usuarioEditar->getRol() === 'Admin') ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">
                            <?= $usuarioEditar ? 'Nueva contraseña (dejar vacío para mantener)' : 'Contraseña' ?>
                        </label>
                        <input type="password" name="password" class="form-control form-control-sm" minlength="4" <?= $usuarioEditar ? '' : 'required' ?>>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-sm"><?= $usuarioEditar ? 'Actualizar Usuario' : 'Guardar Usuario' ?></button>
                        <?php if ($usuarioEditar): ?>
                            <a href="index.php?route=usuarios" class="btn btn-outline-secondary btn-sm">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h2 class="h6 mb-0">Usuarios del Sistema</h2>
                <span class="badge bg-secondary"><?= count($usuarios) ?> registros</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usr): ?>
                            <tr>
                                <td class="text-muted"><?= $usr->getId() ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($usr->getNombre()) ?></td>
                                <td><?= htmlspecialchars($usr->getEmail()) ?></td>
                                <td>
                                    <span class="badge <?= $usr->getRol() === 'Admin' ? 'bg-dark' : 'bg-secondary' ?>">
                                        <?= htmlspecialchars($usr->getRol()) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="index.php?route=usuarios&action=editar_form&id=<?= $usr->getId() ?>" class="btn btn-outline-primary btn-sm">Editar</a>
                                    <?php if (($usr->getId() != ($_SESSION['user_id'] ?? 0))): ?>
                                        <form method="POST" action="index.php?route=usuarios&action=eliminar" class="d-inline" onsubmit="return confirm('¿Eliminar este usuario?');">
                                            <input type="hidden" name="id" value="<?= $usr->getId() ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                        </form>
                                    <?php endif; ?>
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