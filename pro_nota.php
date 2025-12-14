<?php
session_start();

//clases
require_once __DIR__ . "/clases/usuario.php";
require_once __DIR__ . "/clases/Admin.php";
require_once __DIR__ . "/clases/Profesional.php";

//objeto
if (!isset($_SESSION['usuario_obj'])) {
    header("Location: /proyecto/login/login.php");
    exit;
}

$usuario = unserialize($_SESSION['usuario_obj']);

//solo pa pros
if (!$usuario instanceof Profesional) {
    echo "<h2 style='color:red; text-align:center; margin-top:40px;'>No tienes permiso para acceder a esta página.</h2>";
    exit;
}

$profesionalId = $usuario->getId();

//validar clienteeee
if (!isset($_GET['id_cliente'])) {
    die("Cliente no especificado.");
}

$idCliente = intval($_GET['id_cliente']);


require_once __DIR__ . "/clases/Database.php";
$conexion = Database::getConnection();
if ($conexion->connect_error) {
    die("Error de conexión");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nota = trim($_POST['nota'] ?? '');

    if ($nota === '') {
        $error = "La nota no puede estar vacía.";
    } else {

        //guardar bd
        $sql = "INSERT INTO notas_clientes (usuario_id, profesional_id, nota)
                VALUES (?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("iis", $idCliente, $profesionalId, $nota);
        $stmt->execute();

        //guardar en txt
        $directorio = __DIR__ . "/notas_clientes";

        //hacer carpeta si no hay
        if (!is_dir($directorio)) {
            mkdir($directorio, 0777, true);
        }

        $archivo = "$directorio/cliente_$idCliente.txt";

        //tetxto
        $textoGuardar = "[" . date("Y-m-d H:i") . "] " . $nota . "\n\n";

        //guardar
        file_put_contents($archivo, $textoGuardar, FILE_APPEND);

        header("Location: pro_clientes.php?mensaje=nota_creada");
        exit;
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Añadir nota</title>
    <link rel="stylesheet" href="css/base.css">
</head>
<body>

<header class="cabecera">
    <div class="logo-container">
        <a href="index.php">
            <img src="assets/img/logo-urbanfit.jpg" class="logo">
        </a>
    </div>
</header>

<main class="contenedor bloque">
    <h2>Añadir nota para el cliente</h2>

    <?php if (isset($error)) : ?>
        <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="nota">Escribe la nota:</label><br>
        <textarea name="nota" id="nota" rows="8" style="width:100%;" required></textarea>

        <br><br>
        <button type="submit" class="boton">Guardar nota</button>
        <a href="pro_clientes.php" class="boton" style="background:#888;">Cancelar</a>
    </form>
</main>

<footer class="pie">
    <div class="contenedor">
        <small>© 2025 — Proyecto DAW R.D.R</small>
    </div>
</footer>

</body>
</html>
