<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Inscription - TO DO LISTE</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: "Andalus"; }
    body { background:#f4f7f8; display:flex; justify-content:center; align-items:center; height:100vh; }

    .register-container {
      background:white;
      padding:40px 50px;
      border-radius:15px;
      box-shadow:0 5px 15px rgba(0,0,0,0.1);
      width:400px;
      text-align:center;
    }

    .register-container h2 {
      margin-bottom:30px;
      color:#4b2950;
    }

    .register-container input[type="text"],
    .register-container input[type="email"],
    .register-container input[type="password"] {
      width:100%;
      padding:12px 15px;
      margin:10px 0;
      border:1px solid #ccc;
      border-radius:8px;
      font-size:16px;
    }

    .register-container button {
      width:100%;
      padding:12px;
      background:#4b2950;
      color:white;
      border:none;
      border-radius:8px;
      font-size:16px;
      font-weight:bold;
      margin-top:15px;
      cursor:pointer;
      transition:0.3s;
    }
    .register-container button:hover {
      background:#2e1531;
    }

    .register-container a {
      display:block;
      margin-top:15px;
      text-decoration:none;
      color:#4b2950;
      font-size:14px;
    }
    .register-container a:hover {
      text-decoration:underline;
    }
  </style>
</head>
<body>

  <div class="register-container">
    <h2>Créer un compte</h2>
    <form action="register_process.php" method="POST">
      <input type="text" name="nom" placeholder="Nom complet" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Mot de passe" required>
      <input type="password" name="password_confirm" placeholder="Confirmer le mot de passe" required>
      <button type="submit">S'inscrire</button>
    </form>
    <a href="login.php">Déjà un compte ? Connectez-vous</a>
  </div>

</body>
</html>
