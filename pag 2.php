<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Empresas de Transporte</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
      background: url("imagenes/fondo.jpeg") no-repeat center center fixed;
      background-size: cover;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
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

    .options {
      display: flex;
      flex-direction: column;
      gap: 50px;  
      margin-top: 50px;
    }

    .option {
      text-decoration: none;
      font-size: 26px;   
      font-weight: bold;
      color: #000;
      padding: 40px 50px; 
      border-radius: 50px;
      border: 3px dashed black;
      text-align: center;
      display: block;
      width: 300px;  
      margin: 0 auto;
      background-color: #b4b4b4; 
      transition: transform 0.3s, opacity 0.3s;
    }

    .option:hover {
      opacity: 0.85;
      transform: scale(1.08);
    }

    /* --- Ajustes responsive --- */
    @media (max-width: 768px) {
      .back-btn {
        font-size: 50px;
      }

      .logo {
        width: 90px;
      }

      .option {
        font-size: 20px;
        width: 250px;
        padding: 30px 40px;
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

      .options {
        gap: 30px;
        margin-top: 30px;
      }

      .option {
        font-size: 18px;
        width: 220px;
        padding: 25px 30px;
        border-width: 2px;
      }
    }
  </style>
</head>
<body>
  <a href="pag 1.php" class="back-btn">←</a>

  <img src="imagenes/logo.png" alt="Logo" class="logo">

  <div class="options">
    <a href="pag 5.php" class="option tundama">TUNDAMA</a>
    <a href="pag 5.php" class="option cootra">COOTRANSDUITAMA</a>
    <a href="pag 5.php" class="option tures">TURESA</a>
  </div>
</body>
</html>


