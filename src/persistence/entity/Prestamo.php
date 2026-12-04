<?php
class Prestamo {
    private ?int $id;
    private int $libroId;
    private string $nombreAlumno;
    private string $matricula;
    private string $fechaPrestamo;
    private string $estado;
    private string $libroTitulo;

    public function __construct(
        ?int $id = null,
        int $libroId = 0,
        string $nombreAlumno = '',
        string $matricula = '',
        string $fechaPrestamo = '',
        string $estado = 'Activo',
        string $libroTitulo = ''
    ) {
        $this->id = $id;
        $this->libroId = $libroId;
        $this->nombreAlumno = $nombreAlumno;
        $this->matricula = $matricula;
        $this->fechaPrestamo = $fechaPrestamo;
        $this->estado = $estado;
        $this->libroTitulo = $libroTitulo;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getLibroId(): int { return $this->libroId; }
    public function setLibroId(int $libroId): void { $this->libroId = $libroId; }

    public function getNombreAlumno(): string { return $this->nombreAlumno; }
    public function setNombreAlumno(string $nombreAlumno): void { $this->nombreAlumno = $nombreAlumno; }

    public function getMatricula(): string { return $this->matricula; }
    public function setMatricula(string $matricula): void { $this->matricula = $matricula; }

    public function getFechaPrestamo(): string { return $this->fechaPrestamo; }
    public function setFechaPrestamo(string $fechaPrestamo): void { $this->fechaPrestamo = $fechaPrestamo; }

    public function getEstado(): string { return $this->estado; }
    public function setEstado(string $estado): void { $this->estado = $estado; }

    public function getLibroTitulo(): string { return $this->libroTitulo; }
    public function setLibroTitulo(string $libroTitulo): void { $this->libroTitulo = $libroTitulo; }
}