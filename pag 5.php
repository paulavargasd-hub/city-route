<?php
include "conec.php";

// Inicializar variable
$empresa = isset($_POST['empresa']) ? trim($_POST['empresa']) : '';
$resultadosEmpresa = [];

if ($empresa !== '') {
    // Consulta filtrada por empresa (LIKE para coincidencias parciales)
    $sqlEmpresa = "SELECT DISTINCT ru.idRuta, ru.Nombre_ruta, e.Nombre_empresa
                   FROM ruta ru
                   JOIN empresa e ON e.idEmpresa = ru.Empresa_idEmpresa
                   WHERE e.Nombre_empresa LIKE CONCAT('%', ?, '%')
                   LIMIT 30";
    $stmtEmp = mysqli_prepare($conn, $sqlEmpresa);
    mysqli_stmt_bind_param($stmtEmp, "s", $empresa);
    mysqli_stmt_execute($stmtEmp);
    $resEmp = mysqli_stmt_get_result($stmtEmp);

    while ($row = mysqli_fetch_assoc($resEmp)) {
        $resultadosEmpresa[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buscar rutas por empresa</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: url("imagenes/fondo.jpeg") no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      text-align: center;
      padding: 20px;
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
      margin-top: 90px;
    }

    form {
      margin: 20px auto;
      display: flex;
      justify-content: center;
      gap: 12px;
      flex-wrap: wrap;
    }

    input[type="text"] {
      padding: 10px 15px;
      min-width: 300px;
      border: 2px solid #ddd;
      border-radius: 25px;
      outline: none;
      font-size: 16px;
      color: #333;
    }

    input[type="submit"] {
      padding: 10px 20px;
      border-radius: 25px;
      border: none;
      background: #ffd966;
      font-weight: bold;
      cursor: pointer;
      font-size: 16px;
    }

    input[type="submit"]:hover {
      background: #ffcc33;
    }

    .routes-container {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      justify-content: center;
      margin-top: 20px;
    }

    .route-btn {
      display: inline-block;
      padding: 12px 22px;
      border-radius: 999px;
      background: #b4b4b4;
      text-decoration: none;
      color: #111;
      font-weight: bold;
      box-shadow: 0 2px 5px rgba(0,0,0,.2);
    }

    .route-btn:hover {
      background: #ddd;
    }

    /* ----------- RESPONSIVE ----------- */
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
        margin-top: 100px;
      }

      h3 {
        font-size: 20px;
      }

      p {
        font-size: 16px;
      }

      input[type="text"] {
        min-width: 250px;
        font-size: 15px;
        padding: 8px 12px;
      }

      input[type="submit"] {
        padding: 8px 15px;
        font-size: 15px;
      }

      .route-btn {
        padding: 10px 18px;
        font-size: 15px;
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
        margin-top: 80px;
      }

      h3 {
        font-size: 18px;
      }

      p {
        font-size: 14px;
      }

      input[type="text"] {
        width: 85%;
        min-width: unset;
        padding: 8px 10px;
        font-size: 14px;
      }

      input[type="submit"] {
        width: 40%;
        padding: 7px 10px;
        font-size: 14px;
      }

      .route-btn {
        padding: 8px 14px;
        font-size: 14px;
        margin: 4px;
      }

      .routes-container {
        gap: 8px;
      }
    }
  </style>
</head>
<body>
  <!-- Botón retroceso -->
  <a href="pag 1.php" class="back-btn">←</a>

  <!-- Logo -->
  <img src="imagenes/logo.png" alt="Logo" class="logo">

  <h2>Buscador de rutas por empresa</h2>

  <form method="post" action="">
    <input type="text" name="empresa" placeholder="Escribe el nombre de la empresa..." value="<?= htmlspecialchars($empresa) ?>">
    <input type="submit" value="Buscar">
  </form>

  <?php if ($empresa !== ''): ?>
    <h3>Resultados de la empresa: <?= htmlspecialchars($empresa) ?></h3>
    <?php if (count($resultadosEmpresa) > 0): ?>
      <div class="routes-container">
        <?php foreach ($resultadosEmpresa as $r): ?>
          <a class="route-btn"
             href="pag 6.php?ruta_id=<?= urlencode($r['idRuta']) ?>&ruta=<?= urlencode($r['Nombre_ruta']) ?>">
             <?= htmlspecialchars($r['Nombre_ruta']) ?>
          </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p>No se encontraron resultados para esta empresa.</p>
    <?php endif; ?>
  <?php endif; ?>
</body>
</html>
