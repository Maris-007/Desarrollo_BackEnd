<?php
class CategoriaRepository extends Repository {

    public function findAll(): array {
        $stmt = $this->db->prepare("SELECT id, nombre, descripcion FROM categorias ORDER BY nombre ASC");
        $stmt->execute();
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[] = new Categoria($row['id'], $row['nombre'], $row['descripcion'] ?? '');
        }
        return $result;
    }

    public function findById(int $id): ?Categoria {
        $stmt = $this->db->prepare("SELECT id, nombre, descripcion FROM categorias WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new Categoria($row['id'], $row['nombre'], $row['descripcion'] ?? '');
    }

    public function save(object $entity): bool {
        if (!$entity instanceof Categoria) {
            return false;
        }
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)");
        return $stmt->execute([
            ':nombre' => $entity->getNombre(),
            ':descripcion' => $entity->getDescripcion()
        ]);
    }

    public function update(object $entity): bool {
        if (!$entity instanceof Categoria) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id = :id");
        return $stmt->execute([
            ':id' => $entity->getId(),
            ':nombre' => $entity->getNombre(),
            ':descripcion' => $entity->getDescripcion()
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}