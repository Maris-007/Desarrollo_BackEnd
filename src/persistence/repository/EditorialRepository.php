<?php
class EditorialRepository extends Repository {

    public function findAll(): array {
        $stmt = $this->db->prepare("SELECT id, nombre, pais, sitio_web FROM editoriales ORDER BY nombre ASC");
        $stmt->execute();
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[] = new Editorial($row['id'], $row['nombre'], $row['pais'], $row['sitio_web'] ?? '');
        }
        return $result;
    }

    public function findById(int $id): ?Editorial {
        $stmt = $this->db->prepare("SELECT id, nombre, pais, sitio_web FROM editoriales WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new Editorial($row['id'], $row['nombre'], $row['pais'], $row['sitio_web'] ?? '');
    }

    public function save(object $entity): bool {
        if (!$entity instanceof Editorial) {
            return false;
        }
        $stmt = $this->db->prepare("INSERT INTO editoriales (nombre, pais, sitio_web) VALUES (:nombre, :pais, :sitio_web)");
        return $stmt->execute([
            ':nombre' => $entity->getNombre(),
            ':pais' => $entity->getPais(),
            ':sitio_web' => $entity->getSitioWeb()
        ]);
    }

    public function update(object $entity): bool {
        if (!$entity instanceof Editorial) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE editoriales SET nombre = :nombre, pais = :pais, sitio_web = :sitio_web WHERE id = :id");
        return $stmt->execute([
            ':id' => $entity->getId(),
            ':nombre' => $entity->getNombre(),
            ':pais' => $entity->getPais(),
            ':sitio_web' => $entity->getSitioWeb()
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM editoriales WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}