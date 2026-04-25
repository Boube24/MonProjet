<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Connexion à la base
$conn = mysqli_connect("localhost", "root", "", "stage");
if (!$conn) die("Erreur : " . mysqli_connect_error());

// Ajouter tâche
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['task'])) {
    $task = trim(mysqli_real_escape_string($conn, $_POST['task']));
    if ($task) {
        $user_id = $_SESSION['user_id'];
        // Ajout direct de la nouvelle tâche
        mysqli_query($conn, "INSERT INTO tasks (user_id, task, created_at) VALUES ('$user_id', '$task', NOW())");
        header("Location: todo.php"); // Redirection après ajout
        exit();
    } else {
        $error = "Veuillez saisir une tâche.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter une tâche</title>
<style>
body { font-family: Arial; background:#f4f7f8; margin:0; padding:0; }
header { background:#4b2950; color:white; padding:20px; text-align:center; }
.container { max-width:500px; margin:50px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
h2 { text-align:center; margin-bottom:20px; }
form { display:flex; flex-direction:column; }
input[type=text] { padding:10px; border-radius:5px; border:1px solid #ccc; margin-bottom:10px; font-size:16px; }
button { padding:10px 20px; border:none; background:#4b2950; color:white; font-size:16px; border-radius:5px; cursor:pointer; }
button:hover { background:#2f1833; }
.error { color:red; text-align:center; margin-bottom:10px; }
a { display:block; text-align:center; margin-top:10px; color:#4b2950; text-decoration:none; }
a:hover { color:#2f1833; }
</style>
</head>
<body>

<header>
    <h1>Ajouter une tâche</h1>
</header>

<div class="container">
    <h2>Nouvelle tâche</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST" action="add_task.php">
        <input type="text" name="task" placeholder="Nom de la tâche" required>
        <button type="submit">Ajouter</button>
    </form>

    <a href="todo.php">Retour à ma To-Do List</a>
</div>
</body>
</html>
