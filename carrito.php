<?php
session_start();

$usuarioId = $_SESSION['id_usuario'] ?? 0;
$cookieName = "carrito_usuario_" . $usuarioId;

/*recortar carrito cookie*/
if (!isset($_SESSION['carrito']) && isset($_COOKIE[$cookieName])) {
    $_SESSION['carrito'] = json_decode($_COOKIE[$cookieName], true);
}

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

/*eliminar producto*/
if (isset($_GET['eliminar'])) {
    $idEliminar = $_GET['eliminar'];

    if (isset($_SESSION['carrito'][$idEliminar])) {
        unset($_SESSION['carrito'][$idEliminar]);
    }

    setcookie($cookieName, json_encode($_SESSION['carrito']), time() + (86400 * 30), "/");

    header("Location: carrito.php");
    exit;
}

/*añadir oroducti*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {

    $id      = $_POST['id'];
    $nombre  = $_POST['nombre'];
    $precio  = floatval($_POST['precio']);

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]['cantidad']++;
    } else {
        $_SESSION['carrito'][$id] = [
            'id'       => $id,
            'nombre'   => $nombre,
            'precio'   => $precio,
            'cantidad' => 1
        ];
    }

    setcookie($cookieName, json_encode($_SESSION['carrito']), time() + (86400 * 30), "/");


    header("Location: carrito.php");
    exit;
}

/*vaciar carrito*/
if (isset($_GET['accion']) && $_GET['accion'] === 'vaciar') {

    $_SESSION['carrito'] = [];
    setcookie($cookieName, json_encode([]), time() + (86400 * 30), "/");

    header("Location: carrito.php");
    exit;
}

?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Carrito</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="./css/base.css">
</head>
<body>

<header class="cabecera">
    <div class="menu-desplegable" id="menu-desplegable">☰</div>

    <div class="contenedor-cabecera-contenido">
        <div class="logo-container">
            <a href="index.php">
                <img src="assets/img/logo-urbanfit.jpg" alt="Logo UrbanFit" class="logo">
            </a>
        </div>

        <nav class="menu" id="menu">
            <a href="index.php">Catálogo</a>
            <a href="servicios.html">Servicios</a>
            <a href="index.php#contacto">Contacto</a>
        </nav>

        <div class="auth" style="margin-left:auto; display:flex; gap:15px; align-items:center;">
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <span>Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
                <a href="/proyecto/login/logout.php">Cerrar sesión</a>
            <?php else: ?>
                <a href="/proyecto/login/login.php">Iniciar sesión</a>
                <a href="/proyecto/login/registro.php">Registrarse</a>
            <?php endif; ?>
        </div>
    </div>

    <a href="carrito.php" id="boton-carrito" class="boton-carrito">🛒</a>
</header>

<div class="carrito-contenedor">
    <h2>Carrito de compra</h2>

    <?php if (empty($_SESSION['carrito'])): ?>

        <p class="carrito-vacio">Tu carrito está vacío.</p>

    <?php else: ?>

        <table class="carrito-tabla tabla-urbanfit">
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th></th>
            </tr>

            <?php
            $total_general = 0;

            foreach ($_SESSION['carrito'] as $id => $item):
                $total = $item['precio'] * $item['cantidad'];
                $total_general += $total;
            ?>
                <tr>
                    <td><?= htmlspecialchars($item['nombre']) ?></td>
                    <td><?= number_format($item['precio'], 2) ?> €</td>
                    <td><?= $item['cantidad'] ?></td>
                    <td><?= number_format($total, 2) ?> €</td>
                    <td>
                        <a href="carrito.php?eliminar=<?= $id ?>" class="eliminar-item">✖</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p class="total-general">
            <strong>Total: <?= number_format($total_general, 2) ?> €</strong>
        </p>

        <p>
            <a href="carrito.php?accion=vaciar" class="enlace-vaciar">Vaciar carrito</a>
        </p><br/>

        <p>
            <a href="checkout.php" class="boton boton-ir-pagar">Ir a pagar</a>
        </p>

    <?php endif; ?>

</div>

<script src="./js/app.js"></script>
</body>
</html>
