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

// Vérifier si formulaire soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['task'])) {
    $new_task = trim(mysqli_real_escape_string($conn, $_POST['task']));
    if ($new_task) {
        mysqli_query($conn, "UPDATE tasks SET task='$new_task' WHERE id='$task_id' AND user_id='$user_id'");
        header("Location: todo.php");
        exit();
    }
}

// Récupérer tâche actuelle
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
<title>Modifier tâche</title>
<style>
body { font-family: Arial; background:#f4f7f8; margin:0; padding:0; }
header { background:#4b2950; color:white; padding:20px; text-align:center; }
.container { max-width:500px; margin:50px auto; background:white; padding:30px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
h2 { text-align:center; margin-bottom:20px; }
form { display:flex; flex-direction:column; }
input[type=text] { padding:10px; border-radius:5px; border:1px solid #ccc; margin-bottom:10px; font-size:16px; }
button { padding:10px 20px; border:none; background:#4b2950; color:white; font-size:16px; border-radius:5px; cursor:pointer; }
button:hover { background:#2f1833; }
a { display:block; text-align:center; margin-top:10px; color:#4b2950; text-decoration:none; }
a:hover { color:#2f1833; }
</style>
</head>
<body>

<header>
<h1>Modifier tâche</h1>
</header>

<div class="container">
<h2>Modifier votre tâche</h2>
<form method="POST" action="">
    <input type="text" name="task" value="<?php echo htmlspecialchars($task); ?>" required>
    <button type="submit">Modifier</button>
</form>
<a href="todo.php">Retour à ma To-Do List</a>
</div>

</body>
</html>
