<?php
session_start();

// usuarios logueaos
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login/login.php");
    exit;
}

//llega un id de pedido por get
if (!isset($_GET['id'])) {
    header("Location: mis_pedidos.php");
    exit;
}

$idPedido = (int) $_GET['id'];

$conexion = new mysqli("localhost", "root", "", "urbanfit");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$emailUsuario = $_SESSION['email'] ?? '';

//comprobar que el pedido existe y pertenece a usuario 
$sqlPedido = "SELECT id_pedido, fecha_pedido, total, estado
              FROM pedidos
              WHERE id_pedido = ? AND email = ?";

$stmtPedido = $conexion->prepare($sqlPedido);
$stmtPedido->bind_param("is", $idPedido, $emailUsuario);
$stmtPedido->execute();
$resultPedido = $stmtPedido->get_result();

if ($resultPedido->num_rows === 0) {
    //pedido no existe o no es suyo
    $stmtPedido->close();
    $conexion->close();
    header("Location: mis_pedidos.php");
    exit;
}

$pedido = $resultPedido->fetch_assoc();

//sacar los productos 
$sqlDetalles = "SELECT nombre_producto, precio_unitario, cantidad
                FROM pedido_productos
                WHERE id_pedido = ?";

$stmtDetalles = $conexion->prepare($sqlDetalles);
if ($stmtDetalles === false) {
    die("Error en la consulta de detalles: " . $conexion->error);
}
$stmtDetalles->bind_param("i", $idPedido);
$stmtDetalles->execute();
$resultDetalles = $stmtDetalles->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle pedido #<?php echo $pedido['id_pedido']; ?> - UrbanFit</title>
    <link rel="stylesheet" href="css/base.css">
</head>
<body>

<main class="pagina-pedido-detalle contenedor">

    <h1>Pedido #<?php echo $pedido['id_pedido']; ?></h1>

    <div class="caja-info">
        <p><strong>Fecha:</strong> <?php echo htmlspecialchars($pedido['fecha_pedido']); ?></p>
        <p><strong>Estado:</strong> 
            <span class="estado <?php echo strtolower($pedido['estado']); ?>">
                <?php echo ucfirst($pedido['estado']); ?>
            </span>
        </p>
        <p><strong>Total:</strong> <?php echo number_format($pedido['total'], 2, ',', ' '); ?> €</p>
    </div>

    <h2>Productos del pedido</h2>

    <?php if ($resultDetalles->num_rows === 0): ?>

        <div class="caja-info">
            <p>Este pedido no tiene productos asociados.</p>
        </div>

    <?php else: ?>

        <table class="tabla-urbanfit">
            <thead>
                <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio unidad (€)</th>
                    <th>Subtotal (€)</th>
                </tr>
            </thead>
            <tbody>
            <?php while ($detalle = $resultDetalles->fetch_assoc()):
                $subtotal = $detalle['cantidad'] * $detalle['precio_unitario'];
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($detalle['nombre_producto']); ?></td>
                    <td><?php echo (int) $detalle['cantidad']; ?></td>
                    <td><?php echo number_format($detalle['precio_unitario'], 2, ',', ' '); ?> €</td>
                    <td><?php echo number_format($subtotal, 2, ',', ' '); ?> €</td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

    <?php endif; ?>

    <a href="mis_pedidos.php" class="boton-volver">← Volver a mis pedidos</a>

</main>

</body>
</html>
<?php
$stmtPedido->close();
$stmtDetalles->close();
$conexion->close();
?>
