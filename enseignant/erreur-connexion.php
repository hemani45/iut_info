<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Erreur de connexion</title>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <div class="overlay"></div>

  <div class="box">
    <h1>Mot de passe incorrect</h1>
    <p>Veuillez contacter l’administrateur au <strong>674608601</strong></p>
    <a href="login.php" class="btn">Réessayer</a>
  </div>

  <footer>© 2025 IUT Map - Tous droits réservés</footer>
</body>
</html>
<style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Quicksand', sans-serif;
    }

    body {
      height: 100vh;
      background: url('../accueil.jpg') no-repeat center center/cover;
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      color: #fff;
      text-align: center;
    }

    .overlay {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.6);
      z-index: 0;
    }

    .box {
      position: relative;
      z-index: 1;
      background: rgba(255, 255, 255, 0.1);
      backdrop-filter: blur(10px);
      border-radius: 15px;
      padding: 40px 30px;
      width: 320px;
      box-shadow: 0 0 20px rgba(0,0,0,0.3);
    }

    h1 {
      color: #ff4d4d;
      margin-bottom: 20px;
      font-size: 1.8rem;
    }

    p {
      color: #e5e5e5;
      font-size: 0.95rem;
      margin-bottom: 30px;
    }

    .btn {
      background-color: #fca311;
      color: white;
      padding: 10px 25px;
      border: none;
      border-radius: 25px;
      font-size: 1rem;
      text-decoration: none;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .btn:hover {
      background-color: #ffb703;
    }

    footer {
      position: absolute;
      bottom: 10px;
      font-size: 0.85rem;
      color: #ccc;
      text-align: center;
      width: 100%;
      z-index: 1;
    }
  </style>