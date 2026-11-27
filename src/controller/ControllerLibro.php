<?php
class ControllerLibro extends Controller {

    public function __construct() {
        $this->repository = new LibroRepository();
    }

    protected function validate(object $object): bool {
        if (!$object instanceof Libro) return false;
        return !empty(trim($object->getIsbn()))
            && !empty(trim($object->getTitulo()))
            && !empty(trim($object->getAutor()))
            && $object->getCategoriaId() > 0
            && $object->getDisponibles() >= 0;
    }
}