<?php 
session_start();
//redirigir a catalogo si carrito esta vacio 
if (!isset($_SESSION["carrito"]) || empty($_SESSION["carrito"])) {
    header("Location: carrito.php");
    exit;
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Pago - UrbanFit</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/base.css">
</head>

<body>

<div class="carrito-contenedor">

    <h2>Resumen del pedido</h2>

    <table class="tabla-urbanfit">
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Total</th>
        </tr>

        <?php
        // sumar total
        $total_general = 0;
        foreach ($_SESSION["carrito"] as $item) {
            $total = $item["precio"] * $item["cantidad"];
            $total_general += $total;
        ?>
            <tr>
                <td><?= htmlspecialchars($item["nombre"]) ?></td>
                <td><?= number_format($item["precio"], 2) ?> €</td>
                <td><?= $item["cantidad"] ?></td>
                <td><?= number_format($total, 2) ?> €</td>
            </tr>
        <?php } ?>
    </table>
    
    <p class="total-general">
        <strong>Total: <?= number_format($total_general, 2) ?> €</strong>
    </p>

    <h3 style="margin-top:30px;">Datos para el envío / pago</h3>
    
    <form method="post" action="procesar_pedido.php" id="form-checkout">

        <label for="nombre">Nombre completo</label>
        <input type="text" name="nombre" id="nombre" class="input-urbanfit" required>
        <p id="error-nombre" class="checkout-error"></p>


        <label for="email">Email</label>
        <input type="email" name="email" id="email" class="input-urbanfit" required>
        <p id="error-email" class="checkout-error"></p>


        <label for="direccion">Dirección de envío</label>
        <input type="text" name="direccion" id="direccion" class="input-urbanfit" required>
        <p id="error-direccion" class="checkout-error"></p>

 
        <label for="metodo">Método de pago</label>
        <select name="metodo" id="metodo" class="input-urbanfit">
            <option value="tarjeta">Tarjeta</option>
            <option value="paypal">PayPal</option>
            <option value="bizum">Bizum</option>
        </select>
        <p id="error-metodo" class="checkout-error"></p>

        <button type="submit" class="boton boton-ir-pagar" style="margin-top:15px;">
            Confirmar pedido
        </button>
    </form>

</div>

<script src="js/app.js"></script>
</body>
</html>
