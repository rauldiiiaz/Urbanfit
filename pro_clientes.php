<?php
session_start();

//CLASES POO
require_once __DIR__ . "/clases/usuario.php";
require_once __DIR__ . "/clases/Admin.php";
require_once __DIR__ . "/clases/Profesional.php";

//objeto usuario
if (!isset($_SESSION['usuario_obj'])) {
    echo "<h2 style='color:red; text-align:center; margin-top:40px;'>Debes iniciar sesión.</h2>";
    exit;
}

$usuario = unserialize($_SESSION['usuario_obj']);

//solo pro
if (!$usuario instanceof Profesional) {
    echo "<h2 style='color:red; text-align:center; margin-top:40px;'>No tienes permiso para acceder a esta página.</h2>";
    exit;
}

$profesionalId = $usuario->getId();

require_once __DIR__ . "/clases/Database.php";
$conexion = Database::getConnection();
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

//consulta clientes pro
$sql = "SELECT 
            u.id AS id_cliente,
            u.nombre,
            u.email,
            sc.servicio,
            sc.fecha_inicio,
            sc.fecha_fin,
            sc.estado
        FROM servicios_contratados sc
        INNER JOIN usuarios u ON u.id = sc.usuario_id
        WHERE sc.profesional_id = ?
        ORDER BY sc.fecha_inicio DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $profesionalId);
$stmt->execute();
$resultado = $stmt->get_result();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mis clientes</title>
  <link rel="stylesheet" href="css/base.css">
</head>
<body>

<header class="cabecera">

  <div class="menu-desplegable" id="menu-desplegable">☰</div>

  <div class="contenedor cabecera-contenido">
    <div class="logo-container">
      <a href="index.php">
        <img src="assets/img/logo-urbanfit.jpg" alt="Logo UrbanFit" class="logo">
      </a>
    </div>

    <nav class="menu" id="menu">
      <a href="index.php#catalogo">Catálogo</a>
      <a href="servicios.html">Servicios</a>
      <a href="contacto.php">Contacto</a>

      <a href="mis_pedidos.php">Mis pedidos</a>

      <!--menu solo pro-->
      <a href="pro_clientes.php" class="activo">Clientes</a>

 
      <?php if ($usuario instanceof Admin): ?>
        <a href="admin_pedidos.php">Panel de control</a>
      <?php endif; ?>
    </nav>
  </div>

  <div class="contenedor barra-usuario">
    <div class="auth">
      <span>Hola, <?= htmlspecialchars($usuario->getNombre()) ?></span>
      <a href="/proyecto/login/logout.php">Cerrar sesión</a>
    </div>
  </div>

  <a href="carrito.php" id="boton-carrito" class="boton-carrito">
    🛒
  </a>
</header>


<main class="contenedor bloque">
  <h2>Mis clientes</h2>

  <?php if (isset($_GET['mensaje'])): ?>
      <?php if ($_GET['mensaje'] === 'nota_creada'): ?>
          <div class="mensaje-ok">Nota añadida correctamente.</div>
      <?php elseif ($_GET['mensaje'] === 'baja_ok'): ?>
          <div class="mensaje-baja">Cliente dado de baja correctamente.</div>
      <?php elseif ($_GET['mensaje'] === 'no_autorizado'): ?>
          <div class="mensaje-error">No tienes permiso para modificar este cliente.</div>
      <?php endif; ?>
  <?php endif; ?>


  <?php if ($resultado->num_rows > 0): ?>
    <table class="tabla-urbanfit">
      <thead>
        <tr>
          <th>Nombre</th>
          <th>Email</th>
          <th>Servicio</th>
          <th>Inicio</th>
          <th>Fin</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($fila = $resultado->fetch_assoc()): ?>
          <tr>

            <td><?= htmlspecialchars($fila['nombre']) ?></td>
            <td><?= htmlspecialchars($fila['email']) ?></td>
            <td><?= htmlspecialchars($fila['servicio']) ?></td>
            <td><?= htmlspecialchars($fila['fecha_inicio']) ?></td>
            <td><?= $fila['fecha_fin'] ?: "-" ?></td>

            <td>
                <?php if ($fila['estado'] === 'activo'): ?>
                    <span class="estado-activo">activo</span>
                <?php else: ?>
                    <span class="estado-inactivo">inactivo</span>
                <?php endif; ?>
            </td>

            <td>
              <div class="acciones-botones">

                  <a class="boton" href="pro_nota.php?id_cliente=<?= (int)$fila['id_cliente']; ?>">
                      Añadir nota
                  </a>

                  <a class="boton boton-notas"
                     href="pro_ver_notas.php?id_cliente=<?= (int)$fila['id_cliente']; ?>">
                      Ver notas
                  </a>

                  <?php if ($fila['estado'] === 'activo'): ?>
                      <a class="boton-rojo"
                         href="pro_baja.php?id_cliente=<?= (int)$fila['id_cliente']; ?>">
                          Dar de baja
                      </a>
                  <?php endif; ?>

              </div>
            </td>

          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No tienes clientes asignados todavía.</p>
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

<?php $conexion->close(); ?>
