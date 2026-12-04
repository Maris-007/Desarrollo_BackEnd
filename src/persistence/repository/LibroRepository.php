<?php
class LibroRepository extends Repository {

    public function findAll(): array {
        $sql = "SELECT libros.*, categorias.nombre AS categoria_nombre 
                FROM libros 
                JOIN categorias ON libros.categoria_id = categorias.id 
                ORDER BY libros.titulo ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[] = new Libro(
                $row['id'],
                $row['isbn'],
                $row['titulo'],
                $row['autor'],
                (int)$row['anio_publicacion'],
                (int)$row['disponibles'],
                (int)$row['categoria_id'],
                $row['categoria_nombre']
            );
        }
        return $result;
    }

    public function findById(int $id): ?Libro {
        $sql = "SELECT libros.*, categorias.nombre AS categoria_nombre 
                FROM libros 
                JOIN categorias ON libros.categoria_id = categorias.id 
                WHERE libros.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new Libro(
            $row['id'],
            $row['isbn'],
            $row['titulo'],
            $row['autor'],
            (int)$row['anio_publicacion'],
            (int)$row['disponibles'],
            (int)$row['categoria_id'],
            $row['categoria_nombre']
        );
    }

    public function save(object $entity): bool {
        if (!$entity instanceof Libro) {
            return false;
        }
        $sql = "INSERT INTO libros (isbn, titulo, autor, anio_publicacion, disponibles, categoria_id) 
                VALUES (:isbn, :titulo, :autor, :anio, :disponibles, :categoria_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':isbn' => $entity->getIsbn(),
            ':titulo' => $entity->getTitulo(),
            ':autor' => $entity->getAutor(),
            ':anio' => $entity->getAnioPublicacion(),
            ':disponibles' => $entity->getDisponibles(),
            ':categoria_id' => $entity->getCategoriaId()
        ]);
    }

    public function update(object $entity): bool {
        if (!$entity instanceof Libro) {
            return false;
        }
        $sql = "UPDATE libros 
                SET isbn = :isbn, titulo = :titulo, autor = :autor, anio_publicacion = :anio, 
                    disponibles = :disponibles, categoria_id = :categoria_id 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $entity->getId(),
            ':isbn' => $entity->getIsbn(),
            ':titulo' => $entity->getTitulo(),
            ':autor' => $entity->getAutor(),
            ':anio' => $entity->getAnioPublicacion(),
            ':disponibles' => $entity->getDisponibles(),
            ':categoria_id' => $entity->getCategoriaId()
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM libros WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}