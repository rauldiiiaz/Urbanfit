<?php
session_start();

//clases poo
require_once __DIR__ . "/clases/usuario.php";
require_once __DIR__ . "/clases/Admin.php";
require_once __DIR__ . "/clases/Profesional.php";

//obj usu
if (!isset($_SESSION['usuario_obj'])) {
    echo "<h2 style='color:red; text-align:center; margin-top:40px;'>Debes iniciar sesión.</h2>";
    exit;
}

$usuario = unserialize($_SESSION['usuario_obj']);

//solo juan y juana
if (!$usuario instanceof Profesional) {
    echo "<h2 style='color:red; text-align:center; margin-top:40px;'>No tienes permiso para acceder a esta página.</h2>";
    exit;
}

//cliente recibido
if (!isset($_GET['id_cliente'])) {
    echo "<h2 style='color:red; text-align:center; margin-top:40px;'>Cliente no especificado.</h2>";
    exit;
}

$idCliente     = (int) $_GET['id_cliente'];
$profesionalId = $usuario->getId();

require_once __DIR__ . "/clases/Database.php";
$conexion = Database::getConnection();
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

//comprobar cliente que es de pro
$sql = "SELECT u.nombre, u.email
        FROM servicios_contratados sc
        INNER JOIN usuarios u ON u.id = sc.usuario_id
        WHERE sc.usuario_id = ?
        AND sc.profesional_id = ?
        LIMIT 1";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $idCliente, $profesionalId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<h2 style='color:red; text-align:center; margin-top:40px;'>Este cliente no está asignado a ti.</h2>";
    $stmt->close();
    $conexion->close();
    exit;
}

$cliente = $result->fetch_assoc();
$stmt->close();

//leer notas desde txt
$archivoNotas = __DIR__ . "/notas_clientes/cliente_" . $idCliente . ".txt";
$lineasNotas  = [];

if (file_exists($archivoNotas)) {
    $lineasNotas = file($archivoNotas, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
}

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Notas de <?= htmlspecialchars($cliente['nombre']); ?> - UrbanFit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/base.css">
</head>
<body>

<header class="cabecera">
  <div class="menu-desplegable" id="menu-desplegable">☰</div>

  <div class="contenedor cabecera-contenido">
    <div class="logo-container">
      <a href="index.php#catalogo">
        <img src="assets/img/logo-urbanfit.jpg" alt="Logo UrbanFit" class="logo">
      </a>
    </div>

    <nav class="menu" id="menu">
      <a href="index.php#catalogo">Catálogo</a>
      <a href="servicios.html">Servicios</a>
      <a href="contacto.php">Contacto</a>
      <a href="mis_pedidos.php">Mis pedidos</a>


      <a href="pro_clientes.php" class="activo">Clientes</a>
    </nav>
  </div>

  <div class="contenedor barra-usuario">
    <div class="auth">
      <span>Hola, <?= htmlspecialchars($usuario->getNombre()) ?></span>
      <a href="/proyecto/login/logout.php">Cerrar sesión</a>
    </div>
  </div>

  <a href="carrito.php" id="boton-carrito" class="boton-carrito">🛒</a>
</header>

<main class="contenedor bloque">

    <h2 class="titulo-notas">Notas de <?= htmlspecialchars($cliente['nombre']) ?></h2>
    <p class="email-notas">Email: <?= htmlspecialchars($cliente['email']) ?></p>

    <div class="botones-notas">
        <a href="pro_nota.php?id_cliente=<?= $idCliente ?>" class="boton">Añadir nueva nota</a>
        <a href="pro_clientes.php" class="boton boton-secundario">Volver a mis clientes</a>
    </div>

    <h3 class="subtitulo-notas">Historial de notas</h3>

    <?php if (empty($lineasNotas)): ?>
        <p class="texto-nota-vacia">
            Este cliente todavía no tiene notas guardadas.
        </p>
    <?php else: ?>
        <ul class="lista-notas">
            <?php foreach ($lineasNotas as $linea): ?>
                <li><?= htmlspecialchars($linea) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</main>

<footer class="pie">
  <div class="contenedor">
    <small>© 2025 — Proyecto DAW R.D.R</small>
  </div>
</footer>

<script src="js/app.js"></script>

</body>
</html>

<?php
$conexion->close();
?>
