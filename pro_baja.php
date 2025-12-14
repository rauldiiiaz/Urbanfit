<?php
session_start();

//clases poo
require_once __DIR__ . "/clases/usuario.php";
require_once __DIR__ . "/clases/Admin.php";
require_once __DIR__ . "/clases/Profesional.php";

//objeto usuario
if (!isset($_SESSION['usuario_obj'])) {
    header("Location: /proyecto/login/login.php");
    exit;
}

$usuario = unserialize($_SESSION['usuario_obj']);

//solo pros
if (!$usuario instanceof Profesional) {
    header("Location: pro_clientes.php?mensaje=no_autorizado");
    exit;
}

$profesionalId = $usuario->getId();

//validar cliente
if (!isset($_GET['id_cliente'])) {
    header("Location: pro_clientes.php");
    exit;
}

$idCliente = (int) $_GET['id_cliente'];


require_once __DIR__ . "/clases/Database.php";
$conexion = Database::getConnection();

//clientes es de profesional?
$sql = "SELECT id 
        FROM servicios_contratados 
        WHERE usuario_id = ? 
          AND profesional_id = ? 
          AND estado = 'activo'";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $idCliente, $profesionalId);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    header("Location: pro_clientes.php?mensaje=no_autorizado");
    exit;
}

//dar baja cliente
$sqlUpdate = "UPDATE servicios_contratados
              SET estado = 'inactivo', fecha_fin = CURDATE()
              WHERE usuario_id = ? AND profesional_id = ?";

$stmt2 = $conexion->prepare($sqlUpdate);
$stmt2->bind_param("ii", $idCliente, $profesionalId);
$stmt2->execute();


header("Location: pro_clientes.php?mensaje=baja_ok");
exit;
