<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Vérifier si l'ID de la tâche est fourni
if (!isset($_GET['id'])) {
    header("Location: todo.php");
    exit();
}

$task_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Connexion à la base de données
$conn = mysqli_connect("localhost", "root", "", "stage");
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Mettre la tâche comme terminée
$update = mysqli_query($conn, "
    UPDATE tasks 
    SET completed = 1, completed_at = NOW() 
    WHERE id = '$task_id' AND user_id = '$user_id'
");

if ($update) {
    header("Location: todo.php");
    exit();
} else {
    die("Erreur lors de la mise à jour de la tâche.");
}
?>
