<?php
include "conec.php";

$destino = isset($_POST['destino']) ? trim($_POST['destino']) : '';
$filas = null;

if ($destino !== '') {
    // Trae idRuta y Nombre_ruta para poder enlazar a pag 4.php
    $sql = "SELECT DISTINCT ru.idRuta, ru.Nombre_ruta
            FROM recorrido r
            JOIN ruta ru   ON ru.idRuta = r.Ruta_idRuta
            JOIN destino d ON d.idDestino = r.Destino_idDestino
            WHERE d.Nombre_destino = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) { die("Error preparando consulta: " . mysqli_error($conn)); }
    mysqli_stmt_bind_param($stmt, "s", $destino);
    if (!mysqli_stmt_execute($stmt)) { die("Error ejecutando consulta: " . mysqli_stmt_error($stmt)); }
    $filas = mysqli_stmt_get_result($stmt);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buscar rutas</title>
<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: url("imagenes/fondo.jpeg") no-repeat center center fixed;
    background-size: cover;
    color: #fff;
    min-height: 100vh;
    padding: 20px;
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
    text-align: center;
    margin-top: 100px;
    color: #fff;
  }

  form.row {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: 20px;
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

  /* ---------- RESPONSIVE ---------- */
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
 
  <a href="pag 1.php" class="back-btn">←</a>

  <img src="imagenes/logo.png" alt="Logo" class="logo">

  <h2>Buscador de rutas por destino</h2>

  <form method="post" class="row" action="pag 3.php">
    <div>
      <input type="text" name="destino" placeholder="Buscar destino..."
             value="<?= htmlspecialchars($destino) ?>">
    </div>
    <div>
      <input type="submit" value="Buscar">
    </div>
  </form>

  <?php if ($filas instanceof mysqli_result && mysqli_num_rows($filas) > 0): ?>
    <h3>Rutas que pasan por “<?= htmlspecialchars($destino) ?>”</h3>
    <div class="routes-container">
      <?php while ($fila = mysqli_fetch_assoc($filas)): ?>
        <a class="route-btn"
           href="pag 4.php?ruta_id=<?= urlencode($fila['idRuta']) ?>&ruta=<?= urlencode($fila['Nombre_ruta']) ?>">
           <?= htmlspecialchars($fila['Nombre_ruta']) ?>
        </a>
      <?php endwhile; ?>
    </div>
  <?php elseif ($filas instanceof mysqli_result): ?>
    <p>No se encontraron rutas para ese destino.</p>
  <?php endif; ?>

</body>
</html>
