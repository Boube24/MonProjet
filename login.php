<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Connexion - TO DO LISTE</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: "Andalus"; }
    body { background:#f4f7f8; display:flex; justify-content:center; align-items:center; height:100vh; }

    .login-container {
      background:white;
      padding:40px 50px;
      border-radius:15px;
      box-shadow:0 5px 15px rgba(0,0,0,0.1);
      width:350px;
      text-align:center;
      position: relative;
    }

    .login-container h2 {
      margin-bottom:30px;
      color:#4b2950;
    }

    .login-container input[type="email"],
    .login-container input[type="password"] {
      width:100%;
      padding:12px 15px;
      margin:10px 0;
      border:1px solid #ccc;
      border-radius:8px;
      font-size:16px;
    }

    .login-container button {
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
    .login-container button:hover {
      background:#2e1531;
    }

    .login-container a {
      display:block;
      margin-top:15px;
      text-decoration:none;
      color:#4b2950;
      font-size:14px;
    }
    .login-container a:hover {
      text-decoration:underline;
    }

    .error-msg {
      color: red;
      font-size: 14px;
      margin-top: 5px;
      display: none;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h2>Connexion</h2>
    <form id="loginForm" action="login_process.php" method="POST">
      <input type="email" name="email" id="email" placeholder="Votre email" required>
      <div class="error-msg" id="emailError">Veuillez entrer un email valide.</div>
      <input type="password" name="password" placeholder="Votre mot de passe" required>
      <button type="submit">Se connecter</button>
    </form>
    <a href="register.php">Créer un compte</a>
    <a href="#">Mot de passe oublié ?</a>
  </div>

  <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
      var emailInput = document.getElementById('email').value;
      var emailError = document.getElementById('emailError');
      var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (!emailPattern.test(emailInput)) {
        e.preventDefault(); // Empêche l'envoi du formulaire
        emailError.style.display = 'block';
      } else {
        emailError.style.display = 'none';
      }
    });
  </script>

</body>
</html>
