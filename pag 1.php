<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elige la mejor opción</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: url("imagenes/fondo.jpeg") no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
    }

    .back-btn {
      position: absolute;
      top: 20px;
      left: 20px;
      font-size: 70px;
      text-decoration: none;
      color: #b4b4b4; 
      font-weight: bold;
    }

    .logo {
      position: fixed;
      top: 20px;
      right: 20px;
      width: 120px;
      border: 1px solid black;
      background: white;
      border-radius: 5px;
      z-index: 1000;
    }

    h1 {
      margin-top: 100px;
      text-align: center;
      font-size: 36px;
      font-weight: bold;
      color: #000;
    }

    .options {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 60px;
      gap: 50px;
    }

    .option {
      display: flex;
      align-items: center;
      text-decoration: none;
      font-size: 22px;
      font-weight: bold;
      color: #000;
    }

    .option img {
      width: 70px;
      height: auto;
      margin-right: 15px;
    }

    .btn {
      background-color: #b4b4b4; 
      padding: 12px 25px;
      border-radius: 12px;
      text-transform: uppercase;
      letter-spacing: 2px;
      font-weight: bold;
      color: #000;
    }

    .btn:hover {
      background-color: #ffeb99;
    }

    /* --- Ajustes responsive sin cambiar el diseño --- */
    @media (max-width: 768px) {
      .back-btn {
        font-size: 50px;
      }

      .logo {
        width: 90px;
      }

      h1 {
        font-size: 28px;
        margin-top: 80px;
      }

      .option {
        font-size: 18px;
      }

      .option img {
        width: 55px;
      }

      .btn {
        padding: 10px 20px;
        font-size: 16px;
      }
    }

    @media (max-width: 480px) {
      .back-btn {
        font-size: 40px;
        top: 15px;
        left: 15px;
      }

      .logo {
        width: 70px;
        top: 15px;
        right: 15px;
      }

      h1 {
        font-size: 22px;
        margin-top: 70px;
      }

      .options {
        gap: 30px;
        margin-top: 40px;
      }

      .option {
        flex-direction: column;
        text-align: center;
        gap: 10px;
      }

      .option img {
        width: 50px;
        margin-right: 0;
      }

      .btn {
        padding: 8px 15px;
        font-size: 14px;
        letter-spacing: 1px;
      }
    }
  </style>
</head>
<body>
  <a href="index (pagina principal).php" class="back-btn">←</a>

  <img src="imagenes/logo.png" alt="Logo" class="logo">

  <h1>Elige la mejor opción</h1>

  <div class="options">
    <a href="pag 3.php" class="option">
      <img src="https://cdn-icons-png.flaticon.com/512/854/854878.png" alt="Mapa">
      <span class="btn">Buscar por destino</span>
    </a>

    <a href="pag 5.php" class="option">
      <img src="https://cdn-icons-png.flaticon.com/512/61/61205.png" alt="Bus">
      <span class="btn">Buscar por empresa</span>
    </a>
  </div>
</body>
</html>



