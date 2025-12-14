<?php
session_start();

//mandar login si no hay sesion
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$conexion = new mysqli("localhost", "root", "", "urbanfit");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

//guardar id usuario
$idUsuario = $_SESSION['id'];

//sacar notas usuario
$sql = "SELECT n.nota, n.fecha, u.nombre AS profesional
        FROM notas_clientes n
        INNER JOIN usuarios u ON n.profesional_id = u.id
        WHERE n.usuario_id = ?
        ORDER BY n.fecha DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();
$resultado = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis notas</title>
    <link rel="stylesheet" href="css/base.css"> <!-- tu archivo de estilos -->
</head>
<body>

<h1 class="titulo-notas">Mis notas</h1>

<div class="contenedor-notas">

    <?php if ($resultado->num_rows > 0): ?>

        <?php while ($fila = $resultado->fetch_assoc()): ?>
            <div class="nota-card">
                <h3 class="nota-profesional">Profesional: <?= htmlspecialchars($fila['profesional']) ?></h3>
                <p class="nota-texto"><?= nl2br(htmlspecialchars($fila['nota'])) ?></p>
                <p class="nota-fecha"><?= htmlspecialchars($fila['fecha']) ?></p>
            </div>
        <?php endwhile; ?>

    <?php else: ?>
        <p class="nota-vacia">Todavía no tienes notas registradas.</p>
    <?php endif; ?>

</div>

</body>
</html>
