<?php
session_start();

// clases poo
require_once __DIR__ . "/clases/usuario.php";
require_once __DIR__ . "/clases/Admin.php";
require_once __DIR__ . "/clases/Profesional.php";

//objeto usuario
if (!isset($_SESSION['usuario_obj'])) {
    header("Location: login/login.php");
    exit;
}

$usuario = unserialize($_SESSION['usuario_obj']);

//pa que solo entre ek admin
if (!$usuario instanceof Admin) {
    header("Location: login/login.php");
    exit;
}


$conexion = new mysqli("localhost", "root", "", "urbanfit");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

//validar id pedido
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID de pedido no proporcionado.");
}

$id_pedido = (int) $_GET['id'];

//sacar datos pedido
$sql_pedido = "SELECT * FROM pedidos WHERE id_pedido = $id_pedido";
$resultado_pedido = $conexion->query($sql_pedido);

if ($resultado_pedido->num_rows === 0) {
    die("Pedido no encontrado.");
}

$pedido = $resultado_pedido->fetch_assoc();

//sacar productos pedido
$sql_productos = "
    SELECT nombre_producto, cantidad, precio_unitario
    FROM pedido_productos
    WHERE id_pedido = $id_pedido
";

$resultado_productos = $conexion->query($sql_productos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del pedido</title>
    <link rel="stylesheet" href="./css/base.css">
</head>
<body>

<div class="admin-container">
    <h1>Detalle del pedido #<?= $id_pedido ?></h1>

    <p>
        <a class="admin-link" href="admin_pedidos.php">Volver a administración de pedidos</a> |
        <a class="admin-link" href="admin_productos.php">Ir a productos / stock</a> |
        <a class="admin-link" href="index.php">Volver a la tienda</a>
    </p>

    <h2>Datos del cliente</h2>
    <ul>
        <li><strong>Nombre:</strong> <?= htmlspecialchars($pedido['nombre']); ?></li>
        <li><strong>Email:</strong> <?= htmlspecialchars($pedido['email']); ?></li>
        <li><strong>Dirección:</strong> <?= htmlspecialchars($pedido['direccion']); ?></li>
        <li><strong>Método de pago:</strong> <?= htmlspecialchars($pedido['metodo_pago']); ?></li>
        <li><strong>Total:</strong> <?= number_format($pedido['total'], 2); ?> €</li>
        <li><strong>Fecha del pedido:</strong> <?= $pedido['fecha_pedido']; ?></li>
    </ul>

    <h2>Productos del pedido</h2>

    <table class="admin-table">
        <tr>
            <th>Nombre</th>
            <th>Cantidad</th>
            <th>Precio unitario (€)</th>
            <th>Subtotal (€)</th>
        </tr>

        <?php if ($resultado_productos->num_rows > 0): ?>
            <?php while ($fila = $resultado_productos->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($fila['nombre_producto']); ?></td>
                    <td><?= $fila['cantidad']; ?></td>
                    <td><?= number_format($fila['precio_unitario'], 2); ?></td>
                    <td><?= number_format($fila['cantidad'] * $fila['precio_unitario'], 2); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4">Este pedido no tiene productos.</td></tr>
        <?php endif; ?>
    </table>

    <br>
    <a class="admin-link" href="admin_pedidos.php">← Volver a pedidos</a>
</div>

</body>
</html>
