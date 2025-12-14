<?php
session_start();

// solo pa los que esten registraos
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login/login.php"); 
    exit;
}

$conexion = new mysqli("localhost", "root", "", "urbanfit");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// email del usuario logueao
$emailUsuario = $_SESSION['email'] ?? '';

// sacar los pedidos del usuario
$sql = "SELECT id_pedido, fecha_pedido, total, estado
        FROM pedidos
        WHERE email = ?
        ORDER BY fecha_pedido DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $emailUsuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis pedidos - UrbanFit</title>
    <link rel="stylesheet" href="css/base.css">
</head>
<body>

<main class="pagina-pedidos contenedor">

    <h1>Mis pedidos</h1>

    <!--boton volver -->
    <p style="margin-bottom: 15px;">
        <a href="index.php" class="boton-volver">← Volver al inicio</a>
    </p>

    <p class="saludo">
        Hola <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong>,
        estos son tus pedidos asociados al correo
        <strong><?php echo htmlspecialchars($emailUsuario); ?></strong>:
    </p>

    <?php if ($resultado->num_rows === 0): ?>

        <div class="caja-info">
            <p>No tienes ningún pedido realizado todavía.</p>
            <a class="boton" href="index.php">Volver a la tienda</a>
        </div>

    <?php else: ?>

        <table class="tabla-urbanfit">
            <thead>
                <tr>
                    <th>ID pedido</th>
                    <th>Fecha</th>
                    <th>Total (€)</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
            <?php while ($pedido = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($pedido['id_pedido']); ?></td>
                    <td><?php echo htmlspecialchars($pedido['fecha_pedido']); ?></td>
                    <td><?php echo number_format($pedido['total'], 2, ',', ' '); ?> €</td>

                    <td>
                        <span class="estado <?php echo strtolower($pedido['estado']); ?>">
                            <?php echo ucfirst($pedido['estado']); ?>
                        </span>
                    </td>

                    <td>
                        <a class="boton-detalle" href="mis_pedidos_detalle.php?id=<?php echo $pedido['id_pedido']; ?>">
                            Ver detalles
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>

    <?php endif; ?>

</main>

</body>
</html>

<?php
$stmt->close();
$conexion->close();
?>
