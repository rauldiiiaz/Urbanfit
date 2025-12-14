<?php
session_start();

/*comprobar post*/ 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: contacto.php");
    exit;
}

$servidor = "localhost";
$usuario  = "root";
$clave    = "";
$bd       = "urbanfit";

$conexion = new mysqli($servidor, $usuario, $clave, $bd);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

/*sacar espacios y eso */
$nombre   = trim($_POST['nombre']   ?? '');
$email    = trim($_POST['email']    ?? '');
$telefono = trim($_POST['telefono'] ?? '');
$interes  = trim($_POST['interes']  ?? '');
$objetivo = trim($_POST['objetivo'] ?? '');

/*insert  datos*/
$sql = "INSERT INTO solicitudes_contacto (nombre, email, telefono, interes, objetivo)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta: " . $conexion->error);
}

$stmt->bind_param("sssss", $nombre, $email, $telefono, $interes, $objetivo);
if ($stmt->execute()) {

    ?>
    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <title>Solicitud enviada</title>
        <link rel="stylesheet" href="css/base.css">
    </head>
    <body class="pagina-contacto">
        <main class="contenedor bloque">
            <h2>¡Solicitud enviada correctamente!</h2>
            <p class="intro-contacto introduccion-servicios">
                Hemos recibido tu solicitud de información sobre 
                <strong><?= htmlspecialchars($interes) ?></strong>.<br>
                En breve el equipo de UrbanFit se pondrá en contacto contigo.
            </p>

            <p><a href="contacto.php">Volver a la página de contacto</a></p>
        </main>
    </body>
    </html>
    <?php
} else {
    echo "Error al guardar los datos: " . $stmt->error;
}

$stmt->close();
$conexion->close();
