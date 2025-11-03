<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>City Route</title>
  <style>
    /* Estilos generales */
    body {
      margin: 0;
      padding: 0;
      font-family: 'Arial', sans-serif;
      background: url("imagenes/fondo.jpeg") no-repeat center center fixed;
      background-size: cover;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
    }

    .container {
      background-color: rgba(0, 0, 0, 0.4); /* fondo semitransparente para contraste */
      padding: 20px;
      border-radius: 20px;
      width: 90%;
      max-width: 400px;
    }

    .logo {
      width: 80%;
      max-width: 280px;
      border: 1px solid #000;
      background: #fff;
      padding: 10px;
      border-radius: 20px;
      box-shadow: 0 0 15px rgba(0,0,0,0.4);
    }

    .slogan a {
      display: inline-block;
      margin-top: 20px;
      font-size: 20px;
      font-weight: bold;
      color: #f9e84f;
      text-transform: uppercase;
      text-shadow: 1px 1px 2px black;
      text-decoration: none;
      line-height: 1.4;
    }

    .slogan a:hover {
      color: #fff200;
      text-decoration: underline;
    }

    .icon {
      font-size: 28px;
      color: red;
      vertical-align: middle;
      margin-right: 8px;
    }

    /* ----- Responsividad ----- */
    @media (max-width: 768px) {
      body {
        background-attachment: scroll;
        background-size: cover;
        height: 100vh;
      }

      .container {
        width: 90%;
        padding: 15px;
      }

      .logo {
        width: 85%;
        max-width: 240px;
      }

      .slogan a {
        font-size: 18px;
      }

      .icon {
        font-size: 24px;
      }
    }

    @media (max-width: 480px) {
      .container {
        padding: 10px;
        width: 95%;
      }

      .logo {
        width: 90%;
        max-width: 200px;
      }

      .slogan a {
        font-size: 16px;
      }

      .icon {
        font-size: 22px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <img src="imagenes/logo.png" alt="City Route Logo" class="logo">

    <div class="slogan">
      <a href="pag 1.php">
        <span class="icon">📍</span> TU VIAJE,<br> NUESTRA MISIÓN
      </a>
    </div>
  </div>
</body>
</html>


