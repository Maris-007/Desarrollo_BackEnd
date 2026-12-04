<?php
class Editorial {
    private ?int $id;
    private string $nombre;
    private string $pais;
    private string $sitioWeb;

    public function __construct(?int $id = null, string $nombre = '', string $pais = '', string $sitioWeb = '') {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->pais = $pais;
        $this->sitioWeb = $sitioWeb;
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $nombre): void { $this->nombre = $nombre; }

    public function getPais(): string { return $this->pais; }
    public function setPais(string $pais): void { $this->pais = $pais; }

    public function getSitioWeb(): string { return $this->sitioWeb; }
    public function setSitioWeb(string $sitioWeb): void { $this->sitioWeb = $sitioWeb; }
}