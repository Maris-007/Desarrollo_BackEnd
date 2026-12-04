<?php
class ControllerEditorial extends Controller {

    public function __construct() {
        $this->repository = new EditorialRepository();
    }

    protected function validate(object $object): bool {
        if (!$object instanceof Editorial) {
            return false;
        }
        return !empty(trim($object->getNombre())) && !empty(trim($object->getPais()));
    }
}