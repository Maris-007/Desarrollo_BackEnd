<?php
class LibroRepository extends Repository {

    public function findAll(): array {
        $sql = "SELECT l.*, c.nombre AS categoria_nombre 
                FROM libros l 
                INNER JOIN categorias c ON l.categoria_id = c.id 
                ORDER BY l.titulo ASC";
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
        $sql = "SELECT l.*, c.nombre AS categoria_nombre 
                FROM libros l 
                INNER JOIN categorias c ON l.categoria_id = c.id 
                WHERE l.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) return null;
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
        /** @var Libro $entity */
        $sql = "INSERT INTO libros (isbn, titulo, autor, anio_publicacion, disponibles, categoria_id) 
                VALUES (:isbn, :titulo, :autor, :anio, :disponibles, :categoria_id)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':isbn'         => $entity->getIsbn(),
            ':titulo'       => $entity->getTitulo(),
            ':autor'        => $entity->getAutor(),
            ':anio'         => $entity->getAnioPublicacion(),
            ':disponibles'  => $entity->getDisponibles(),
            ':categoria_id' => $entity->getCategoriaId()
        ]);
    }

    public function update(object $entity): bool {
        /** @var Libro $entity */
        $sql = "UPDATE libros 
                SET isbn = :isbn, titulo = :titulo, autor = :autor, anio_publicacion = :anio, 
                    disponibles = :disponibles, categoria_id = :categoria_id 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id'           => $entity->getId(),
            ':isbn'         => $entity->getIsbn(),
            ':titulo'       => $entity->getTitulo(),
            ':autor'        => $entity->getAutor(),
            ':anio'         => $entity->getAnioPublicacion(),
            ':disponibles'  => $entity->getDisponibles(),
            ':categoria_id' => $entity->getCategoriaId()
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM libros WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}