<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title><?php echo $title ?? "Ma To-Do List"; ?></title>
<style>
/* ======= CSS commun ======= */
body {
    font-family: "Andalus", Arial, sans-serif;
    background: #f4f7f8;
    margin: 0;
    padding: 0;
}
a { text-decoration:none; }

/* HEADER */
header {
    background: #4b2950;
    color: white;
    padding: 20px 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header h1 { margin:0; font-size:24px; }
.logout-btn {
    background: #fff;
    color: #4b2950;
    padding:8px 18px;
    border-radius:20px;
    font-weight:bold;
    transition:0.3s;
}
.logout-btn:hover { background:#e6e6e6; }

/* CONTENU */
.container {
    max-width: 900px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(238, 232, 232, 0.93);
}
</style>
</head>
<body>
<header>
    <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_nom']); ?> !</h1>
    <a href="logout.php" class="logout-btn">Déconnexion</a>
</header>
<div class="container">
