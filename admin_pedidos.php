<?php
session_start();

//clases poo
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

//estados pedido
$estados_validos = ["pendiente", "procesando", "enviado", "completado", "cancelado"];

//actualizar estado
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_pedido    = isset($_POST["id_pedido"]) ? (int) $_POST["id_pedido"] : 0;
    $nuevo_estado = isset($_POST["estado"]) ? $_POST["estado"] : "";

    if ($id_pedido > 0 && in_array($nuevo_estado, $estados_validos, true)) {
        $stmt = $conexion->prepare("UPDATE pedidos SET estado = ? WHERE id_pedido = ?");
        $stmt->bind_param("si", $nuevo_estado, $id_pedido);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: admin_pedidos.php");
    exit;
}

//consulta pedidos
$sql = "SELECT id_pedido, nombre, email, total, fecha_pedido, estado 
        FROM pedidos 
        ORDER BY id_pedido DESC";

$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrar pedidos</title>
    <link rel="stylesheet" href="./css/base.css">
</head>
<body>

<div class="admin-container">
    <h1>Administrar pedidos</h1>

    <!--panel admin-->
    <nav class="admin-nav">
        <a href="admin_pedidos.php" class="activo">Pedidos</a>
        <a href="admin_productos.php">Productos / Stock</a>
        <a href="index.php">Volver a la tienda</a>
    </nav>

    <table class="admin-table">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Email</th>
            <th>Total (€)</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php if ($resultado && $resultado->num_rows > 0): ?>
            <?php while ($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?= $fila["id_pedido"] ?></td>
                    <td><?= htmlspecialchars($fila["nombre"]) ?></td>
                    <td><?= htmlspecialchars($fila["email"]) ?></td>
                    <td><?= number_format($fila["total"], 2) ?> €</td>
                    <td><?= $fila["fecha_pedido"] ?></td>

                    <td>
                        <form method="post" style="margin:0; display:inline-block;">
                            <input type="hidden" name="id_pedido" value="<?= $fila['id_pedido']; ?>">

                            <select name="estado" class="admin-select">
                                <?php foreach ($estados_validos as $estado): ?>
                                    <option value="<?= $estado; ?>"
                                        <?php if ($fila["estado"] === $estado) echo "selected"; ?>>
                                        <?= ucfirst($estado); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <button type="submit" class="admin-btn">Guardar</button>
                        </form>
                    </td>

                    <td>
                        <a class="admin-link" href="admin_detalle_pedido.php?id=<?= $fila['id_pedido']; ?>">
                            Ver detalles
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7">No hay pedidos.</td>
            </tr>
        <?php endif; ?>

    </table>
</div>

</body>
</html>
