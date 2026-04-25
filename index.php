<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Bienvenue - TO DO LISTE</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: "Andalus", sans-serif; }
    html, body { height:100%; }

    body {
      display:flex;
      justify-content:center;
      align-items:center;
      background:rgba(114, 55, 111, 0.99); /* fond similaire à la page d'accueil */
      color:#333;
      text-align:center;
    }

    .welcome-container {
      max-width:700px;
      padding:50px 40px;
      background: linear-gradient(135deg, #cec8caff, #deb3f4ff); /* légèrement coloré, plus doux que blanc */
      border-radius:20px;
      box-shadow: 0 10px 25px rgba(18, 16, 16, 0.1);
      text-align:center;
    }

    h1 {
      font-size:40px;
      margin-bottom:20px;
      color: #694070ff; /* violet du thème */
    }

    p {
      font-size:16px;
      margin-bottom:30px;
      color: #555;
    }

    .btn {
      padding:14px 35px;
      background: #4b2950; /* couleur principale */
      color:white;
      border-radius:30px;
      text-decoration:none;
      font-weight:bold;
      font-size:18px;
      transition:0.3s;
    }

    .btn:hover {
      background:#6a1b9a;
      transform: scale(1.05);
    }

    @media(max-width:768px) {
      h1 { font-size:36px; }
      p { font-size:16px; }
      .btn { font-size:16px; padding:12px 30px; }
    }
  </style>
</head>
<body>

  <div class="welcome-container">
    <h1>Bienvenue dans  votre TO DO LISTE</h1>
    <p>Gérez vos tâches et vos projets facilement et efficacement !</p>
    <a href="acceil.php" class="btn">Commencer maintenant</a>
  </div>

</body>
</html>
