<?php
class FrontController {

    private function requireAuth(): void {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?route=login');
            exit;
        }
    }

    public function handleRequest(): void {
        $route = $_GET['route'] ?? 'home';
        $action = $_GET['action'] ?? 'index';
        $mensaje = null;
        $error = null;
        $rootPath = dirname(__DIR__);

        switch ($route) {
            // 1. PORTADA DIGITAL (Pública)
            case 'home':
                require_once $rootPath . '/view/home/index.php';
                break;

            // 2. CATÁLOGO PÚBLICO DE LIBROS (Pública)
            case 'catalogo':
                $libroCtrl = new ControllerLibro();
                $libros = $libroCtrl->getRepository()->findAll();
                require_once $rootPath . '/view/libros/catalogo_publico.php';
                break;

            // 3. LOGIN (Pública)
            case 'login':
                if (isset($_SESSION['user_id'])) {
                    header('Location: index.php?route=libros');
                    exit;
                }
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $userCtrl = new ControllerUser();
                    if ($userCtrl->login($_POST['email'] ?? '', $_POST['password'] ?? '')) {
                        header('Location: index.php?route=libros');
                        exit;
                    } else {
                        $error = "Correo o contraseña incorrectos.";
                    }
                }
                require_once $rootPath . '/view/auth/login.php';
                break;

            // 4. REGISTRO DE NUEVO USUARIO (Pública)
            case 'registro':
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $userCtrl = new ControllerUser();
                    $ok = $userCtrl->registrar(
                        $_POST['nombre'] ?? '',
                        $_POST['email'] ?? '',
                        $_POST['password'] ?? '',
                        'Bibliotecario'
                    );
                    if ($ok) {
                        $mensaje = "Usuario registrado correctamente. Ahora puedes iniciar sesión.";
                    } else {
                        $error = "No se pudo registrar (verifica que el correo no exista y la contraseña tenga mínimo 4 caracteres).";
                    }
                }
                require_once $rootPath . '/view/auth/registro.php';
                break;

            // 5. LOGOUT
            case 'logout':
                $userCtrl = new ControllerUser();
                $userCtrl->logout();
                header('Location: index.php?route=home');
                exit;

            // 6. CRUD LIBROS (Privada - Requiere Sesión)
            case 'libros':
                $this->requireAuth();
                $libroCtrl = new ControllerLibro();
                $catCtrl = new ControllerCategoria();

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    try {
                        if ($action === 'crear') {
                            $libro = new Libro(
                                null,
                                trim($_POST['isbn']),
                                trim($_POST['titulo']),
                                trim($_POST['autor']),
                                (int)$_POST['anio_publicacion'],
                                (int)$_POST['disponibles'],
                                (int)$_POST['categoria_id']
                            );
                            $libroCtrl->save($libro) ? $mensaje = "Libro agregado." : $error = "Datos inválidos.";
                        } elseif ($action === 'editar') {
                            $libro = new Libro(
                                (int)$_POST['id'],
                                trim($_POST['isbn']),
                                trim($_POST['titulo']),
                                trim($_POST['autor']),
                                (int)$_POST['anio_publicacion'],
                                (int)$_POST['disponibles'],
                                (int)$_POST['categoria_id']
                            );
                            $libroCtrl->update($libro) ? $mensaje = "Libro actualizado." : $error = "Error al actualizar.";
                        } elseif ($action === 'eliminar') {
                            $libroCtrl->delete((int)$_POST['id']) ? $mensaje = "Libro eliminado." : $error = "No se pudo eliminar.";
                        }
                    } catch (Exception $e) {
                        $error = "Error en operación: verifica que el ISBN no esté duplicado.";
                    }
                }

                $libroEditar = ($action === 'editar_form' && isset($_GET['id']))
                    ? $libroCtrl->getRepository()->findById((int)$_GET['id'])
                    : null;
                $libros = $libroCtrl->getRepository()->findAll();
                $categorias = $catCtrl->getRepository()->findAll();
                require_once $rootPath . '/view/libros/index.php';
                break;

            // 7. CRUD CATEGORÍAS (Privada - Requiere Sesión)
            case 'categorias':
                $this->requireAuth();
                $catCtrl = new ControllerCategoria();

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    try {
                        if ($action === 'crear') {
                            $cat = new Categoria(null, trim($_POST['nombre']), trim($_POST['descripcion']));
                            $catCtrl->save($cat) ? $mensaje = "Categoría creada." : $error = "Nombre requerido.";
                        } elseif ($action === 'editar') {
                            $cat = new Categoria((int)$_POST['id'], trim($_POST['nombre']), trim($_POST['descripcion']));
                            $catCtrl->update($cat) ? $mensaje = "Categoría actualizada." : $error = "Error al actualizar.";
                        } elseif ($action === 'eliminar') {
                            $catCtrl->delete((int)$_POST['id']) ? $mensaje = "Categoría eliminada." : $error = "No se puede eliminar (tiene libros asociados).";
                        }
                    } catch (Exception $e) {
                        $error = "No se pudo completar la operación (posible duplicado o libros asociados).";
                    }
                }

                $categoriaEditar = ($action === 'editar_form' && isset($_GET['id']))
                    ? $catCtrl->getRepository()->findById((int)$_GET['id'])
                    : null;
                $categorias = $catCtrl->getRepository()->findAll();
                require_once $rootPath . '/view/categorias/index.php';
                break;

            // 8. CRUD USUARIOS (Privada - Requiere Sesión)
            case 'usuarios':
                $this->requireAuth();
                $userCtrl = new ControllerUser();

                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    try {
                        if ($action === 'crear') {
                            $ok = $userCtrl->registrar($_POST['nombre'], $_POST['email'], $_POST['password'], $_POST['rol']);
                            $ok ? $mensaje = "Usuario creado." : $error = "Correo duplicado o contraseña muy corta.";
                        } elseif ($action === 'editar') {
                            $user = new User((int)$_POST['id'], trim($_POST['nombre']), trim($_POST['email']), $_POST['password'] ?? '', $_POST['rol']);
                            $userCtrl->update($user) ? $mensaje = "Usuario actualizado." : $error = "Error al actualizar.";
                        } elseif ($action === 'eliminar') {
                            if ((int)$_POST['id'] === (int)$_SESSION['user_id']) {
                                $error = "No puedes eliminar tu propio usuario activo.";
                            } else {
                                $userCtrl->delete((int)$_POST['id']) ? $mensaje = "Usuario eliminado." : $error = "No se pudo eliminar.";
                            }
                        }
                    } catch (Exception $e) {
                        $error = "Error al procesar usuario.";
                    }
                }

                $usuarioEditar = ($action === 'editar_form' && isset($_GET['id']))
                    ? $userCtrl->getRepository()->findById((int)$_GET['id'])
                    : null;
                $usuarios = $userCtrl->getRepository()->findAll();
                require_once $rootPath . '/view/usuarios/index.php';
                break;

            default:
                http_response_code(404);
                echo "<h1>404 - Página no encontrada</h1>";
                break;
        }
    }
}