<?php require_once dirname(__DIR__) . '/layout/header.php'; ?>

<section class="p-4 bg-white border rounded-3 shadow-sm">
    <div class="row align-items-center">
        <div class="col-md-9">
            <h1 class="h3 mb-2">Sistema de Gestión y Catálogo de Biblioteca</h1>
            <p class="text-muted mb-3">
                Plataforma web para la consulta del acervo bibliográfico y la administración interna de libros, categorías y usuarios.
            </p>
        </div>
        <div class="col-md-3 text-md-end mb-3 mb-md-0">
            <?php if (file_exists(dirname(__DIR__, 2) . '/resources/images/images.jpg')): ?>
                <img src="resources/images/images.jpg" alt="Logo Biblioteca" class="img-thumbnail" style="max-height: 75px;">
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-3 mt-2 pt-3 border-top">
        <div class="col-md-6">
            <div class="p-3 border rounded bg-light h-100">
                <h2 class="h6 fw-bold">Consulta de Acervo</h2>
                <p class="small text-muted mb-3">Explora los títulos disponibles, autores, categorías y existencias sin necesidad de iniciar sesión.</p>
                <a href="index.php?route=catalogo" class="btn btn-outline-primary btn-sm">Ir al Catálogo Público</a>
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-3 border rounded bg-light h-100">
                <h2 class="h6 fw-bold">Administración del Sistema</h2>
                <p class="small text-muted mb-3">Inicia sesión para gestionar el inventario de libros, clasificar categorías y administrar cuentas de usuario.</p>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="index.php?route=libros" class="btn btn-dark btn-sm">Ir a Gestión de Libros</a>
                <?php else: ?>
                    <a href="index.php?route=login" class="btn btn-dark btn-sm">Iniciar Sesión</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php require_once dirname(__DIR__) . '/layout/footer.php'; ?>