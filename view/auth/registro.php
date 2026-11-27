<?php
$mensaje = $mensaje ?? null;
$error = $error ?? null;
require_once dirname(__DIR__) . '/layout/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h1 class="h5 mb-0">Registro de Usuario</h1>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?route=registro">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña (mínimo 4 caracteres)</label>
                        <input type="password" name="password" class="form-control" minlength="4" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Registrarse</button>
                </form>
                <div class="mt-3 text-center">
                    <small>¿Ya tienes cuenta? <a href="index.php?route=login">Inicia sesión</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layout/footer.php'; ?>