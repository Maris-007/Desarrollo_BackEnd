<?php
class ControllerUser extends Controller {

    public function __construct() {
        $this->repository = new UserRepository();
    }

    protected function validate(object $object): bool {
        if (!$object instanceof User) return false;
        return !empty(trim($object->getNombre())) && filter_var($object->getEmail(), FILTER_VALIDATE_EMAIL);
    }

    public function login(string $email, string $password): bool {
        /** @var UserRepository $repo */
        $repo = $this->repository;
        $user = $repo->findByEmail($email);

        if ($user && password_verify($password, $user->getPassword())) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user->getId();
            $_SESSION['user_nombre'] = $user->getNombre();
            $_SESSION['user_rol'] = $user->getRol();
            SimpleLogger::getInstance()->info("Inicio de sesión exitoso", ["email" => $email]);
            return true;
        }

        SimpleLogger::getInstance()->error("Intento fallido de inicio de sesión", ["email" => $email]);
        return false;
    }

    public function registrar(string $nombre, string $email, string $password, string $rol = 'Bibliotecario'): bool {
        /** @var UserRepository $repo */
        $repo = $this->repository;
        if ($repo->findByEmail($email) !== null || strlen($password) < 4) {
            return false;
        }
        $nuevo = new User(null, trim($nombre), trim($email), $password, $rol);
        return $this->save($nuevo);
    }

    public function logout(): void {
        SimpleLogger::getInstance()->info("Cierre de sesión", ["user_id" => $_SESSION['user_id'] ?? null]);
        session_unset();
        session_destroy();
    }
}