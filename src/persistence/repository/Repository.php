<?php
abstract class Repository {
    protected PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    abstract public function findAll(): array;
    abstract public function findById(int $id): ?object;
    abstract public function save(object $entity): bool;
    abstract public function update(object $entity): bool;
    abstract public function delete(int $id): bool;
}