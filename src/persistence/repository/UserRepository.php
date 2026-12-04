<?php
class UserRepository extends Repository {

    public function findAll(): array {
        $stmt = $this->db->prepare("SELECT id, nombre, email, rol FROM usuarios ORDER BY id ASC");
        $stmt->execute();
        $result = [];
        foreach ($stmt->fetchAll() as $row) {
            $result[] = new User($row['id'], $row['nombre'], $row['email'], '', $row['rol']);
        }
        return $result;
    }

    public function findById(int $id): ?User {
        $stmt = $this->db->prepare("SELECT id, nombre, email, password, rol FROM usuarios WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new User($row['id'], $row['nombre'], $row['email'], $row['password'], $row['rol']);
    }

    public function findByEmail(string $email): ?User {
        $stmt = $this->db->prepare("SELECT id, nombre, email, password, rol FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return new User($row['id'], $row['nombre'], $row['email'], $row['password'], $row['rol']);
    }

    public function save(object $entity): bool {
        if (!$entity instanceof User) {
            return false;
        }
        $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, :rol)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':nombre' => $entity->getNombre(),
            ':email' => $entity->getEmail(),
            ':password' => password_hash($entity->getPassword(), PASSWORD_DEFAULT),
            ':rol' => $entity->getRol()
        ]);
    }

    public function update(object $entity): bool {
        if (!$entity instanceof User) {
            return false;
        }
        if (!empty($entity->getPassword())) {
            $sql = "UPDATE usuarios SET nombre = :nombre, email = :email, password = :password, rol = :rol WHERE id = :id";
            $params = [
                ':id' => $entity->getId(),
                ':nombre' => $entity->getNombre(),
                ':email' => $entity->getEmail(),
                ':password' => password_hash($entity->getPassword(), PASSWORD_DEFAULT),
                ':rol' => $entity->getRol()
            ];
        } else {
            $sql = "UPDATE usuarios SET nombre = :nombre, email = :email, rol = :rol WHERE id = :id";
            $params = [
                ':id' => $entity->getId(),
                ':nombre' => $entity->getNombre(),
                ':email' => $entity->getEmail(),
                ':rol' => $entity->getRol()
            ];
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM usuarios WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}