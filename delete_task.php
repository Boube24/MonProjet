<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: todo.php");
    exit();
}

$task_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Connexion à la base
$conn = mysqli_connect("localhost","root","","stage");
if (!$conn) die("Erreur : " . mysqli_connect_error());

// Supprimer la tâche si confirmation reçue via GET
if (isset($_GET['confirm']) && $_GET['confirm'] == 1) {
    mysqli_query($conn, "DELETE FROM tasks WHERE id='$task_id' AND user_id='$user_id'");
    header("Location: todo.php");
    exit();
}

// Récupérer le nom de la tâche pour affichage
$result = mysqli_query($conn, "SELECT task FROM tasks WHERE id='$task_id' AND user_id='$user_id'");
if (mysqli_num_rows($result) === 0) {
    header("Location: todo.php");
    exit();
}
$task = mysqli_fetch_assoc($result)['task'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Supprimer tâche</title>
<style>
body { font-family: Arial; background:#f4f7f8; margin:0; padding:0; }
header { background:#4b2950; color:white; padding:20px; text-align:center; }
.container { max-width:500px; margin:50px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); text-align:center; }
button { padding:10px 20px; border:none; background:#d9534f; color:white; font-size:16px; border-radius:5px; cursor:pointer; margin:10px; }
button:hover { background:#c9302c; }
a { display:inline-block; margin-top:10px; color:#4b2950; text-decoration:none; }
a:hover { color:#2f1833; }
</style>
<script>
// Confirmation avant suppression
function confirmDelete() {
    if (confirm("Voulez-vous vraiment supprimer cette tâche ?")) {
        window.location.href = "delete_task.php?id=<?php echo $task_id; ?>&confirm=1";
    } else {
        window.location.href = "todo.php";
    }
}
</script>
</head>
<body>

<header>
    <h1>Supprimer tâche</h1>
</header>

<div class="container">
    <h2>Voulez-vous supprimer cette tâche ?</h2>
    <p><strong><?php echo htmlspecialchars($task); ?></strong></p>
    <button onclick="confirmDelete()">Supprimer</button>
    <a href="todo.php">Annuler</a>
</div>

</body>
</html>
