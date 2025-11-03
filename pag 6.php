<?php
include "conec.php";

if (!isset($_GET['ruta_id']) || !ctype_digit($_GET['ruta_id'])) {
  die("Ruta inválida.");
}
$rutaId = (int)$_GET['ruta_id'];
$rutaNombre = isset($_GET['ruta']) ? $_GET['ruta'] : "";

// Info de la ruta
$sqlInfo = "SELECT ru.Nombre_ruta, ru.salida, ru.llegada, e.Nombre_empresa
            FROM ruta ru
            JOIN empresa e ON e.idEmpresa = ru.Empresa_idEmpresa
            WHERE ru.idRuta = ?";
$stmtInfo = mysqli_prepare($conn, $sqlInfo);
mysqli_stmt_bind_param($stmtInfo, "i", $rutaId);
mysqli_stmt_execute($stmtInfo);
$resInfo = mysqli_stmt_get_result($stmtInfo);
$meta = mysqli_fetch_assoc($resInfo);

// Destinos
$sqlDest = "SELECT d.Nombre_destino
            FROM recorrido r
            JOIN destino d ON d.idDestino = r.Destino_idDestino
            WHERE r.Ruta_idRuta = ?
            ORDER BY r.idRecorrido ASC";
$stmtDest = mysqli_prepare($conn, $sqlDest);
mysqli_stmt_bind_param($stmtDest, "i", $rutaId);
mysqli_stmt_execute($stmtDest);
$resDest = mysqli_stmt_get_result($stmtDest);

$puntos = [];
while ($row = mysqli_fetch_assoc($resDest)) { $puntos[] = trim($row['Nombre_destino']); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recorrido de la ruta <?= htmlspecialchars($meta['Nombre_ruta'] ?? $rutaNombre) ?></title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: url("imagenes/fondo.jpeg") no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      padding: 20px;
      text-align: center; 
      min-height: 100vh;
    }

    .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
      font-size: 70px;
      text-decoration: none;
      color: #b4b4b4; 
      font-weight: bold;
      z-index: 100;
    }

    .logo {
      position: fixed;
      top: 20px;
      right: 20px;
      width: 120px;
      border: 1px solid #fff;
      background: white;
      border-radius: 5px;
      z-index: 1000;
    }

    h2, h3, p {
      color: #fff;
    }

    .pill {
      display: inline-block;
      padding: 8px 14px;
      border-radius: 999px;
      margin: 6px;
      background: rgba(255,255,255,0.9);
      color: #111;
      font-weight: bold;
      box-shadow: 0 2px 4px rgba(0,0,0,.2);
    }

    iframe {
      width: 80%;
      height: 460px;
      border: 0;
      margin-top: 20px;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0,0,0,.3);
    }

    a.map-link {
      display: inline-block;
      padding: 10px 18px;
      background: #b4b4b4;
      color: #111;
      text-decoration: none;
      border-radius: 8px;
      font-weight: bold;
      margin-top: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,.3);
    }

    a.map-link:hover {
      background: #b4b4b4; 
      color: white;
    }

    /* ----------- Responsive ajustes ----------- */
    @media (max-width: 768px) {
      .back-btn {
        font-size: 50px;
        top: 15px;
        left: 15px;
      }

      .logo {
        width: 90px;
        top: 15px;
        right: 15px;
      }

      h2 {
        font-size: 24px;
        margin-top: 90px;
      }

      h3 {
        font-size: 20px;
      }

      p {
        font-size: 16px;
      }

      .pill {
        font-size: 15px;
        padding: 7px 12px;
      }

      iframe {
        width: 90%;
        height: 380px;
      }

      a.map-link {
        font-size: 15px;
        padding: 8px 14px;
      }
    }

    @media (max-width: 480px) {
      .back-btn {
        font-size: 40px;
        top: 10px;
        left: 10px;
      }

      .logo {
        width: 70px;
        top: 10px;
        right: 10px;
      }

      h2 {
        font-size: 20px;
        margin-top: 70px;
      }

      h3 {
        font-size: 18px;
      }

      p {
        font-size: 14px;
      }

      .pill {
        font-size: 13px;
        padding: 6px 10px;
        margin: 4px;
      }

      iframe {
        width: 95%;
        height: 300px;
      }

      a.map-link {
        font-size: 14px;
        padding: 7px 12px;
      }
    }
  </style>
</head>
<body>
  <!-- Botón retroceso -->
  <a href="pag 5.php" class="back-btn">←</a>

  <!-- Logo -->
  <img src="imagenes/logo.png" alt="Logo" class="logo">

  <h2>Ruta: <?= htmlspecialchars($meta['Nombre_ruta'] ?? $rutaNombre) ?></h2>

  <?php if ($meta): ?>
    <p><strong>Empresa:</strong> <?= htmlspecialchars($meta['Nombre_empresa']) ?><br>
       <strong>Salida:</strong> <?= htmlspecialchars($meta['salida']) ?> &nbsp; | &nbsp;
       <strong>Llegada:</strong> <?= htmlspecialchars($meta['llegada']) ?></p>
  <?php endif; ?>

  <h3>Recorrido (en orden):</h3>

  <?php if (count($puntos) > 0): ?>
    <ol style="list-style: none; padding: 0;">
      <?php foreach ($puntos as $p): ?>
        <li class="pill"><?= htmlspecialchars($p) ?></li>
      <?php endforeach; ?>
    </ol>

    <?php
    if (count($puntos) >= 2) {
      $origin = urlencode($puntos[0] .", Duitama, Boyacá, Colombia");
      $destination = urlencode(end($puntos).", Duitama, Boyacá, Colombia");
      $waypoints = "";
      if (count($puntos) > 2) {
        $intermedios = array_slice($puntos, 1, -1);
        $intermedios = array_slice($intermedios, 0, 23);
        $waypoints = "&waypoints=" . urlencode(implode("|", $intermedios));
      }
      $mapsUrl = "https://www.google.com/maps/dir/?api=1&origin={$origin}&destination={$destination}{$waypoints}&travelmode=DRIVING";
      echo '<p><a class="map-link" href="'.htmlspecialchars($mapsUrl).'" target="_blank">Ver recorrido en Google Maps</a></p>';
      echo '<iframe loading="lazy" allowfullscreen referrerpolicy="no-referrer-when-downgrade" src="'.htmlspecialchars($mapsUrl).'"></iframe>';
    }
    ?>

  <?php else: ?>
    <p>No hay destinos registrados para esta ruta.</p>
  <?php endif; ?>

</body>
</html>

