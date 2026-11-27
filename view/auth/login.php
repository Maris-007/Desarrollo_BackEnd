<?php
$error = $error ?? null;
require_once dirname(__DIR__) . '/layout/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h1 class="h5 mb-0">Iniciar Sesión</h1>
            </div>
            <div class="card-body">
                <form method="POST" action="index.php?route=login">
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" placeholder="admin@upemor.edu.mx" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Entrar</button>
                </form>
                <div class="mt-3 text-center">
                    <small>¿No tienes cuenta? <a href="index.php?route=registro">Regístrate aquí</a></small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/layout/footer.php'; ?>