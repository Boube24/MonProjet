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

// Vérifier les données
if (!isset($_POST['task_id'], $_POST['titre'])) {
    header("Location: todo.php");
    exit();
}

$task_id = intval($_POST['task_id']);
$titre = mysqli_real_escape_string($conn, trim($_POST['titre']));

if ($titre != '') {
    // Ajouter l'étape (toujours en cours)
    mysqli_query($conn, "INSERT INTO steps (task_id, titre, completed, created_at) VALUES ('$task_id', '$titre', 0, NOW())");

    // Vérifier si la tâche est terminée
    $task_result = mysqli_query($conn, "SELECT completed FROM tasks WHERE id='$task_id'");
    $task = mysqli_fetch_assoc($task_result);

    if ($task['completed']) {
        // Si la tâche était terminée, la repasser en cours
        mysqli_query($conn, "UPDATE tasks SET completed=0, completed_at=NULL WHERE id='$task_id'");
    }
}

header("Location: todo.php");
exit();
?>
