<?php
class Libro {
    private ?int $id;
    private string $isbn;
    private string $titulo;
    private string $autor;
    private int $anioPublicacion;
    private int $disponibles;
    private int $categoriaId;
    private ?string $categoriaNombre;

    public function __construct(
        ?int $id = null,
        string $isbn = '',
        string $titulo = '',
        string $autor = '',
        int $anioPublicacion = 2024,
        int $disponibles = 1,
        int $categoriaId = 0,
        ?string $categoriaNombre = null
    ) {
        $this->id = $id;
        $this->isbn = $isbn;
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->anioPublicacion = $anioPublicacion;
        $this->disponibles = $disponibles;
        $this->categoriaId = $categoriaId;
        $this->categoriaNombre = $categoriaNombre;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getIsbn(): string { return $this->isbn; }
    public function setIsbn(string $isbn): void { $this->isbn = $isbn; }

    public function getTitulo(): string { return $this->titulo; }
    public function setTitulo(string $titulo): void { $this->titulo = $titulo; }

    public function getAutor(): string { return $this->autor; }
    public function setAutor(string $autor): void { $this->autor = $autor; }

    public function getAnioPublicacion(): int { return $this->anioPublicacion; }
    public function setAnioPublicacion(int $anioPublicacion): void { $this->anioPublicacion = $anioPublicacion; }

    public function getDisponibles(): int { return $this->disponibles; }
    public function setDisponibles(int $disponibles): void { $this->disponibles = $disponibles; }

    public function getCategoriaId(): int { return $this->categoriaId; }
    public function setCategoriaId(int $categoriaId): void { $this->categoriaId = $categoriaId; }

    public function getCategoriaNombre(): ?string { return $this->categoriaNombre; }
    public function setCategoriaNombre(?string $categoriaNombre): void { $this->categoriaNombre = $categoriaNombre; }
}