<?php
class ControllerCategoria extends Controller {

    public function __construct() {
        $this->repository = new CategoriaRepository();
    }

    protected function validate(object $object): bool {
        if (!$object instanceof Categoria) return false;
        return !empty(trim($object->getNombre()));
    }
}