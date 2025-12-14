<?php

class Usuario {
    protected int $id;
    protected string $nombre;
    protected string $email;
    protected string $rol;

    //constructir
    public function __construct(int $id, string $nombre, string $email, string $rol) {
        $this->id     = $id;
        $this->nombre = $nombre;
        $this->email  = $email;
        $this->rol    = strtolower($rol); 
    }

    //getters
    public function getId(): int {
        return $this->id;
    }

    public function getNombre(): string {
        return $this->nombre;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getRol(): string {
        return $this->rol;
    }

    //metodos
    public function esAdmin(): bool {
        return $this->rol === 'admin';
    }

    public function esPro(): bool {
        return $this->rol === 'pro';
    }
}
