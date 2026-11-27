<?php
abstract class Controller {
    protected ?Repository $repository = null;

    public function getRepository(): ?Repository {
        return $this->repository;
    }

    protected abstract function validate(object $object): bool;

    public function save(object $object): bool {
        try {
            if ($this->validate($object)) {
                $ok = $this->repository->save($object);
                if ($ok) {
                    SimpleLogger::getInstance()->info("Registro guardado exitosamente", ["clase" => get_class($this)]);
                }
                return $ok;
            }
            return false;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al procesar save", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    public function update(object $object): bool {
        try {
            if ($this->validate($object)) {
                $ok = $this->repository->update($object);
                if ($ok) {
                    SimpleLogger::getInstance()->info("Registro actualizado exitosamente", ["clase" => get_class($this)]);
                }
                return $ok;
            }
            return false;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al procesar update", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    public function delete(int $id): bool {
        try {
            $ok = $this->repository->delete($id);
            if ($ok) {
                SimpleLogger::getInstance()->info("Registro eliminado", ["id" => $id, "clase" => get_class($this)]);
            }
            return $ok;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al procesar delete", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }
}