<?php
class ControllerPrestamo extends Controller {

    public function __construct() {
        $this->repository = new PrestamoRepository();
    }

    protected function validate(object $object): bool {
        if (!$object instanceof Prestamo) {
            return false;
        }
        return $object->getLibroId() > 0
            && !empty(trim($object->getNombreAlumno()))
            && !empty(trim($object->getMatricula()))
            && !empty(trim($object->getFechaPrestamo()));
    }
}