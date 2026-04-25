 <!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mon Projet - Accueil</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: "Andalus"; }
    body { background:#f4f7f8; color:#333; line-height:1.6; scroll-behavior: smooth; 
    }

    /* HEADER */
    header {
      position: fixed;
      top:0; left:0; width:100%;
      background:rgba(75, 41, 79, 0.87);
      box-shadow: 0 2px 8px rgba(10, 10, 10, 0.1);
      z-index:1000; 
    }
    .nav-container { display:flex; justify-content:space-between; align-items:center; padding:15px 60px; }
    .nav-container h1 { font-size:24px; color:white; font-family: "Andalus"; }
    nav a { margin-left:25px; text-decoration:none; color:white; font-weight:500; transition:0.3s; }
    nav a:hover { color:black; }

    /* bouton connexion */
    .btn-login {
      padding:8px 20px;
      background:rgba(255,255,255,0.8);
      color:#4b2950;
      border-radius:20px;
      text-decoration:none;
      font-weight:bold;
      transition:0.3s;
      margin-left:20px;
    }
    .btn-login:hover { background:white; color:#4b2950; }

    /* HERO */
    .hero {
      height:90vh;
      display:flex;
      justify-content:center;
      align-items:center;
      text-align:center;
      color:black;
      padding:20px;
      margin-top:60px; /* pour compenser header fixe */
      
    }
    .hero-content { max-width:700px; }
    .hero h2 { font-size:40px; margin-bottom:20px; font-family: "Andalus"; }
    .hero p { font-size:16px; margin-bottom:30px;font-family: "Andalus"; }
    .btn { padding:14px 30px; background:rgba(71, 9, 72, 0.7); color:white; border-radius:30px; text-decoration:none; font-weight:bold; transition:0.3s; }
    .btn:hover { background:black; }

    /* SERVICES */
    .services { display:flex; flex-wrap:wrap; justify-content:center; gap:30px; padding:60px 50px; background:#f4f7f8; }
    .service { background:white; flex:1 1 250px; padding:30px; border-radius:15px; text-align:center; box-shadow:0 5px 15px rgba(5, 5, 5, 0.1); transition:0.3s; }
    .service:hover { transform:translateY(-5px); }
    .service-icon {
      width:80px; height:80px; background:rgba(75, 41, 79, 0.87); border-radius:50%;
      display:flex; justify-content:center; align-items:center; font-size:36px; color:white; margin:0 auto 15px auto;
    }
    .service h3 { margin-bottom:10px; color:black; }
    .service p { color:#555; font-size:15px; }

    /* CONTACT COURTE */
    .contact { background:white; padding:40px 50px; text-align:center; }
    .contact h2 { margin-bottom:15px; font-size:28px; color:#4b2950; }
    .contact p { font-size:16px; color:#333; }

    /* FOOTER */
    footer { background:rgba(93, 1, 87, 0.99); color:white; text-align:center; padding:30px; }
    footer a { color:white; text-decoration:none; margin:0 10px; }
    footer a:hover { text-decoration:underline; }

    /* RESPONSIVE */
    @media(max-width:768px){
      .nav-container { flex-direction:column; }
      nav { margin-top:10px; }
      .services { flex-direction:column; align-items:center; }
    }
  </style>
</head>
<body>

  <!-- HEADER -->
  <header>
    <div class="nav-container">
      <h1>TO DO LISTE</h1>
      <nav>
        <a href="#hero">Accueil</a>
        <a href="#services">Services</a>
        <a href="#contact">Contact</a>
        <a href="login.php" class="btn-login">Connexion</a>
      </nav>
    </div>
  </header>

  <!-- HERO -->
  <section id="hero" class="hero">
    <div class="hero-content">
      <h2>Bienvenue dans votre liste</h2>
      <p>Une plateforme moderne et efficace pour gérer vos tâches et projets en toute simplicité.</p>
      <a href="register.php" class="btn">Commencer maintenant</a>
  
    </div>
  </section>

  <!-- SERVICES -->
  <section id="services" class="services">
    <div class="service">
      <div class="service-icon">📝</div>
      <h3>Gestion de tâches</h3>
      <p>Créez, modifiez et suivez vos tâches facilement et rapidement.</p>
    </div>
    <div class="service">
      <div class="service-icon">⚡</div>
      <h3>Productivité</h3>
      <p>Optimisez votre temps et vos projets avec des outils simples et intuitifs.</p>
    </div>
    <div class="service">
      <div class="service-icon">📊</div>
      <h3>Statistiques</h3>
      <p>Analysez vos performances et visualisez vos progrès de manière claire.</p>
    </div>
  </section>

  <!-- CONTACT COURTE -->
  <section id="contact" class="contact">
    <h2>Contact</h2>
    <p>Email : contact@monappli.com | Téléphone : +222 48065928</p>
  </section>

  <!-- FOOTER -->
  <footer>
    © 2025 - Mon Application
    <br>
    <a href="#services">Services</a> | 
    <a href="#contact">Contact</a> | 
    <a href="#">Mentions légales</a> | 
    <a href="#">Confidentialité</a>
  </footer>

</body>
</html>
