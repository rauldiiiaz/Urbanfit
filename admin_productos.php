<?php
session_start();


require_once __DIR__ . "/clases/usuario.php";
require_once __DIR__ . "/clases/Admin.php";
require_once __DIR__ . "/clases/Profesional.php";

//objeto usuario
if (!isset($_SESSION['usuario_obj'])) {
    header("Location: login/login.php");
    exit;
}

$usuario = unserialize($_SESSION['usuario_obj']);

//solo admin
if (!$usuario instanceof Admin) {
    header("Location: login/login.php");
    exit;
}


$conexion = new mysqli("localhost", "root", "", "urbanfit");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// mas o menos
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_producto = isset($_POST["id_producto"]) ? (int) $_POST["id_producto"] : 0;
    $accion      = isset($_POST["accion"]) ? $_POST["accion"] : "";

    if ($id_producto > 0 && ($accion === "sumar" || $accion === "restar")) {
        $cambio = ($accion === "sumar") ? 1 : -1;

        //que no quiero stock negativoooo
        $sql_actualizar = "
            UPDATE productos
            SET stock = stock + $cambio
            WHERE id = $id_producto
            AND stock + $cambio >= 0
        ";

        $conexion->query($sql_actualizar);
    }

    //recargar tabla
    header("Location: admin_productos.php");
    exit;
}

//consulta productos
$sql = "SELECT id, nombre, stock FROM productos 
        WHERE tipo = 'producto'
        ORDER BY id ASC";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar productos</title>
    <link rel="stylesheet" href="./css/base.css">
</head>
<body>

<div class="admin-container">
    <h1>Administrar stock de productos</h1>

    <nav class="admin-nav">
        <a href="admin_pedidos.php">Pedidos</a>
        <a href="admin_productos.php" class="activo">Productos / Stock</a>
        <a href="index.php">Volver a la tienda</a>
    </nav>

    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Stock</th>
            <th>Modificar stock</th>
        </tr>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila["id"] ?></td>
                    <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                    <td><?= $fila["stock"] ?></td>
                    <td>
                        <form method="post" style="display:inline-block; margin:0;">
                            <input type="hidden" name="id_producto" value="<?= $fila['id']; ?>">
                            <input type="hidden" name="accion" value="restar">
                            <button type="submit" class="admin-btn">-</button>
                        </form>

                        <form method="post" style="display:inline-block; margin:0 0 0 5px;">
                            <input type="hidden" name="id_producto" value="<?= $fila['id']; ?>">
                            <input type="hidden" name="accion" value="sumar">
                            <button type="submit" class="admin-btn">+</button>
                        </form>
                    </td>   
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="4">No hay productos en la base de datos.</td>
            </tr>
        <?php endif; ?>

    </table>
</div>

</body>
</html>
