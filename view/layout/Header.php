<?php
$mensaje = $mensaje ?? null;
$error = $error ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Biblioteca</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="resources/style.css">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php?route=home">Biblioteca UPEMOR</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="index.php?route=home">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php?route=catalogo">Catálogo</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?route=libros">Libros</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?route=categorias">Categorías</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?route=editoriales">Editoriales</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?route=prestamos">Préstamos</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?route=usuarios">Usuarios</a></li>
                <?php endif; ?>
            </ul>
            <div class="d-flex">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="navbar-text text-light me-3 small">Hola, <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario') ?></span>
                    <a href="index.php?route=logout" class="btn btn-outline-light btn-sm">Cerrar Sesión</a>
                <?php else: ?>
                    <a href="index.php?route=login" class="btn btn-outline-light btn-sm me-2">Iniciar Sesión</a>
                    <a href="index.php?route=registro" class="btn btn-primary btn-sm">Registrarse</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container flex-grow-1 mb-5">
    <?php if ($mensaje): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= htmlspecialchars($mensaje) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= htmlspecialchars($error) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>