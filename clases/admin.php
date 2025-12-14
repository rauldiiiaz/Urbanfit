<?php
require_once __DIR__ . "/usuario.php";

class Admin extends Usuario {

    public function __construct(int $id, string $nombre, string $email) {
        parent::__construct($id, $nombre, $email, "admin");
    }

    //metodos solo pal admin
    public function puedeGestionarProductos(): bool {
        return true;
    }

    public function puedeVerPanelAdmin(): bool {
        return true;
    }
}
