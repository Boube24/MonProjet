<?php
// admin.php
session_start();
include("db.php");

// Vérifie si l’utilisateur est bien administrateur
// (tu peux adapter selon ta logique de connexion)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Récupération des statistiques
$total_users = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$total_tasks = $conn->query("SELECT COUNT(*) AS total FROM tasks")->fetch_assoc()['total'];

// Récupération des utilisateurs
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin - To Do List</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * { margin:0; padding:0; box-sizing:border-box; font-family: "Andalus"; }
    body { background:#f4f7f8; color:#333; }

    header {
      background:rgba(75, 41, 79, 0.87);
      color:white;
      padding:15px 60px;
      display:flex;
      justify-content:space-between;
      align-items:center;
    }
    header h1 { font-size:24px; }
    header a { color:white; text-decoration:none; margin-left:20px; font-weight:bold; }
    header a:hover { text-decoration:underline; }

    .container {
      max-width:1000px;
      margin:50px auto;
      background:white;
      padding:30px;
      border-radius:15px;
      box-shadow:0 5px 15px rgba(0,0,0,0.1);
    }

    h2 { text-align:center; margin-bottom:30px; color:#4b2950; }

    .stats {
      display:flex;
      justify-content:space-around;
      margin-bottom:40px;
    }

    .card {
      background:rgba(75,41,79,0.87);
      color:white;
      padding:20px;
      border-radius:10px;
      width:40%;
      text-align:center;
      box-shadow:0 3px 10px rgba(0,0,0,0.2);
    }

    table {
      width:100%;
      border-collapse:collapse;
      margin-top:20px;
    }
    th, td {
      border:1px solid #ddd;
      padding:10px;
      text-align:center;
    }
    th {
      background:rgba(75, 41, 79, 0.87);
      color:white;
    }
    tr:nth-child(even) { background:#f9f9f9; }
    tr:hover { background:#f1f1f1; }

    .btn-delete {
      background:#c0392b;
      color:white;
      padding:6px 10px;
      border:none;
      border-radius:5px;
      cursor:pointer;
      transition:0.3s;
    }
    .btn-delete:hover {
      background:#a93226;
    }

    .logout {
      text-align:center;
      margin-top:20px;
    }
    .logout a {
      background:#4b2950;
      color:white;
      padding:10px 20px;
      border-radius:20px;
      text-decoration:none;
      transition:0.3s;
    }
    .logout a:hover {
      background:black;
    }
  </style>
</head>
<body>

<header>
  <h1>Tableau de Bord - Admin</h1>
  <nav>
    <a href="index.php">Accueil</a>
    <a href="logout.php">Déconnexion</a>
  </nav>
</header>

<div class="container">
  <h2>Bienvenue, Administrateur 👨‍💻</h2>

  <div class="stats">
    <div class="card">
      <h3>👥 Utilisateurs</h3>
      <p><?= $total_users; ?></p>
    </div>
    <div class="card">
      <h3>📝 Tâches</h3>
      <p><?= $total_tasks; ?></p>
    </div>
  </div>

  <h3>Liste des utilisateurs</h3>
  <table>
    <tr>
      <th>ID</th>
      <th>Nom</th>
      <th>Email</th>
      <th>Action</th>
    </tr>
    <?php while($u = $users->fetch_assoc()): ?>
    <tr>
      <td><?= $u['id']; ?></td>
      <td><?= htmlspecialchars($u['nom']); ?></td>
      <td><?= htmlspecialchars($u['email']); ?></td>
      <td>
        <form action="delete_user.php" method="POST" style="display:inline;">
          <input type="hidden" name="id" value="<?= $u['id']; ?>">
          <button type="submit" class="btn-delete" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>

  <div class="logout">
    <a href="logout.php">🔒 Déconnexion</a>
  </div>
</div>

</body>
</html>
