<?php
require_once __DIR__ . "/usuario.php";

class Profesional extends Usuario {

    public function __construct(int $id, string $nombre, string $email) {
        parent::__construct($id, $nombre, $email, "pro");
    }

    //metodos solo pal profesional
    public function puedeVerClientes(): bool {
        return true;
    }

    public function puedeCrearNotas(): bool {
        return true;
    }
}
