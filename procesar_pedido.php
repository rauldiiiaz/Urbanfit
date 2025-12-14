<?php
session_start();

// volver a carrito si no viene por post o el carrito esta vacio 
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['carrito'])) {
    header('Location: carrito.php');
    exit;
}

require __DIR__ . '/login/db.php';

// recoger datos del formulario
$nombre    = trim($_POST['nombre']    ?? '');
$email     = trim($_POST['email']     ?? '');
$direccion = trim($_POST['direccion'] ?? '');
$metodo    = $_POST['metodo_pago']    ?? '';

$errores = [];

if ($nombre === '' || $email === '' || $direccion === '') {
    $errores[] = 'Rellena todos los campos obligatorios.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errores[] = 'El email no es válido.';
}

// calcular total
$total_general = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total_general += $item['precio'] * $item['cantidad'];
}

// mostrar errores y salir si hay errores
if (!empty($errores)) {
    ?>
    <!doctype html>
    <html lang="es">
    <head>
        <meta charset="utf-8">
        <title>Error en el pedido</title>
        <link rel="stylesheet" href="./css/base.css">
    </head>
    <body class="pagina-contacto">
    <div class="contenedor bloque formulario-urbanfit">
        <h2 style="color:#ff4444;">Hay errores en tu pedido</h2>
        <?php foreach ($errores as $e): ?>
            <p><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
        <p><a href="checkout.php" class="enlace-vaciar">Volver a la página de pago</a></p>
    </div>
    </body>
    </html>
    <?php
    exit;
}

// guardar pedido en la base de datos
$sql_pedido = "INSERT INTO pedidos (nombre, email, direccion, metodo_pago, total)
               VALUES (?, ?, ?, ?, ?)";
$stmt = $pdo->prepare($sql_pedido);
$stmt->execute([$nombre, $email, $direccion, $metodo, $total_general]);

$id_pedido = $pdo->lastInsertId();

// guardar productos del pedido
$sql_producto = "INSERT INTO pedido_productos (id_pedido, nombre_producto, precio_unitario, cantidad)
                 VALUES (?, ?, ?, ?)";
$stmt_prod = $pdo->prepare($sql_producto);

//registrar servicios asignando chavales

$asignacionServicios = [
    101 => 11, 
    104 => 11, 
    102 => 6,  
    103 => 6   
];

$sql_sc = "INSERT INTO servicios_contratados 
           (usuario_id, profesional_id, servicio, fecha_inicio, estado) 
           VALUES (?, ?, ?, ?, ?)";

$stmt_sc = $pdo->prepare($sql_sc);

$fecha_hoy = date("Y-m-d");

// obtener el id del cliente si está logueado
$usuario_id = $_SESSION['id_usuario'] ?? null;

foreach ($_SESSION['carrito'] as $item) {

    // registrar el producto normal
    $stmt_prod->execute([
        $id_pedido,
        $item['nombre'],
        $item['precio'],
        $item['cantidad']
    ]);

    //si no hay usuario logueao no registrar servicio
    if (!$usuario_id) continue;

    //comprobar si es  servicio
    $id_producto = intval($item['id']);

    if (array_key_exists($id_producto, $asignacionServicios)) {

        $pro_id = $asignacionServicios[$id_producto];

        // insertar servicio contratado
        $stmt_sc->execute([
            $usuario_id,
            $pro_id,
            $item['nombre'],
            $fecha_hoy,
            "activo"
        ]);
    }
}

// guardar carrito en variable pa mostrar el resumen
$carrito = $_SESSION['carrito'];

//vaciar carrito
$_SESSION['carrito'] = [];

$usuarioId = $_SESSION['id_usuario'] ?? 0;
$cookieName = "carrito_usuario_" . $usuarioId;

//borrar cookie usuario actual
setcookie($cookieName, "", time() - 3600, "/");





?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Pedido confirmado - UrbanFit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./css/base.css">
</head>
<body class="pagina-contacto">

<header class="cabecera">
    <div class="menu-desplegable" id="menu-desplegable">☰</div>

    <div class="contenedor-cabecera-contenido">
        <div class="logo-container">
            <a href="index.php">
                <img src="assets/img/logo-urbanfit.jpg" alt="Logo UrbanFit" class="logo">
            </a>
        </div>

        <nav class="menu" id="menu">
            <a href="index.php#catalogo">Catálogo</a>
            <a href="servicios.html">Servicios</a>
            <a href="contacto.php">Contacto</a>
        </nav>
    </div>
</header>

<main class="contenedor bloque">

    <div class="formulario-urbanfit">
        <h2 class="texto-urbanfit">¡Pedido confirmado!</h2>

        <p>Número de pedido: <strong><?= htmlspecialchars($id_pedido) ?></strong></p>

        <p>Gracias, <strong><?= htmlspecialchars($nombre) ?></strong>. Hemos recibido tu pedido.</p>
        <p>
            Te enviaremos la información a <strong><?= htmlspecialchars($email) ?></strong><br>
            y lo enviaremos a la dirección: <strong><?= htmlspecialchars($direccion) ?></strong>.
        </p>
        <p>Método de pago elegido: <strong><?= htmlspecialchars($metodo) ?></strong></p>

        <h3 style="margin-top:20px;">Resumen del pedido</h3>

        <table class="tabla-urbanfit" style="margin-top:10px;">
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Total</th>
            </tr>
            <?php foreach ($carrito as $item):
                $total = $item['precio'] * $item['cantidad'];
            ?>
                <tr>
                    <td><?= htmlspecialchars($item['nombre']) ?></td>
                    <td><?= number_format($item['precio'], 2) ?> €</td>
                    <td><?= $item['cantidad'] ?></td>
                    <td><?= number_format($total, 2) ?> €</td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p class="total-general" style="margin-top:15px;">
            <strong>Total pagado: <?= number_format($total_general, 2) ?> €</strong>
        </p>

        <p style="margin-top:20px;">
            <a href="index.php" class="boton boton-contacto">Volver a la tienda</a>
        </p>
    </div>

</main>

<script src="./js/app.js"></script>
</body>
</html>
