<?php
  if (isset($_GET['erreur']) && $_GET['erreur'] == '1') {
    echo '<div class="error-message">Nom ou mot de passe incorrect</div>';
  }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>IUT Map - Connexion Enseignant</title>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
  <div class="overlay"></div>

  <div class="login-box">
    <h2>Connexion Enseignant</h2>
    <p>Veuillez entrer vos identifiants</p>
    <form action="../php/connexion.php" method="POST">
      <div class="input-group">
        <i class="fas fa-user"></i>
        <input type="text" name="nom" placeholder="Nom complet" required />
      </div>
      <div class="input-group">
        <i class="fas fa-lock"></i>
        <input type="password" name="code_acces" placeholder="Code d’accès" required />
      </div>
      <button type="submit" class="btn">Se connecter</button>
    </form>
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

  .login-box {
    position: relative;
    z-index: 1;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border-radius: 15px;
    padding: 40px 30px;
    width: 320px;
    text-align: center;
    color: #fff;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
  }

  .login-box h2 {
    margin-bottom: 10px;
    color: #fca311;
    text-transform: uppercase;
    letter-spacing: 1px;
  }

  .login-box p {
    font-size: 0.95rem;
    margin-bottom: 25px;
    color: #e5e5e5;
  }

  .input-group {
    position: relative;
    margin-bottom: 20px;
  }

  .input-group i {
    position: absolute;
    top: 12px;
    left: 12px;
    color: #fca311;
  }

  .input-group input {
    width: 100%;
    padding: 10px 10px 10px 35px;
    border: none;
    border-radius: 25px;
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    font-size: 1rem;
    outline: none;
  }

  .input-group input::placeholder {
    color: #ddd;
  }

  .btn {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 25px;
    background-color: #fca311;
    color: #fff;
    font-size: 1rem;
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
  }
  .error-message {
  background-color: rgba(255, 0, 0, 0.15);
  color: #ff3333;
  padding: 10px 15px;
  border-radius: 8px;
  margin-bottom: 20px;
  font-weight: bold;
  font-size: 0.95rem;
  text-align: center;
  border: 1px solid rgba(255, 0, 0, 0.3);
}
</style>