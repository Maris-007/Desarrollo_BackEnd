<?php
class PrestamoRepository extends Repository {

    public function findAll(): array {
        $sql = "SELECT prestamos.*, libros.titulo AS libro_titulo 
                FROM prestamos 
                JOIN libros ON prestamos.libro_id = libros.id 
                ORDER BY prestamos.fecha_prestamo DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[] = new Prestamo(
                $row['id'],
                (int)$row['libro_id'],
                $row['nombre_alumno'],
                $row['matricula'],
                $row['fecha_prestamo'],
                $row['estado'],
                $row['libro_titulo']
            );
        }
        return $result;
    }

    public function findById(int $id): ?Prestamo {
        $sql = "SELECT prestamos.*, libros.titulo AS libro_titulo 
                FROM prestamos 
                JOIN libros ON prestamos.libro_id = libros.id 
                WHERE prestamos.id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new Prestamo(
            $row['id'],
            (int)$row['libro_id'],
            $row['nombre_alumno'],
            $row['matricula'],
            $row['fecha_prestamo'],
            $row['estado'],
            $row['libro_titulo']
        );
    }

    public function save(object $entity): bool {
        if (!$entity instanceof Prestamo) {
            return false;
        }
        $sql = "INSERT INTO prestamos (libro_id, nombre_alumno, matricula, fecha_prestamo, estado) 
                VALUES (:libro_id, :nombre_alumno, :matricula, :fecha_prestamo, :estado)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':libro_id' => $entity->getLibroId(),
            ':nombre_alumno' => $entity->getNombreAlumno(),
            ':matricula' => $entity->getMatricula(),
            ':fecha_prestamo' => $entity->getFechaPrestamo(),
            ':estado' => $entity->getEstado()
        ]);
    }

    public function update(object $entity): bool {
        if (!$entity instanceof Prestamo) {
            return false;
        }
        $sql = "UPDATE prestamos 
                SET libro_id = :libro_id, nombre_alumno = :nombre_alumno, matricula = :matricula, 
                    fecha_prestamo = :fecha_prestamo, estado = :estado 
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id' => $entity->getId(),
            ':libro_id' => $entity->getLibroId(),
            ':nombre_alumno' => $entity->getNombreAlumno(),
            ':matricula' => $entity->getMatricula(),
            ':fecha_prestamo' => $entity->getFechaPrestamo(),
            ':estado' => $entity->getEstado()
        ]);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM prestamos WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}