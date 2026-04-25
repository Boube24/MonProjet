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

$step_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Connexion à la base
$conn = mysqli_connect("localhost", "root", "", "stage");
if (!$conn) die("Erreur : " . mysqli_connect_error());

// Marquer l'étape comme terminée et enregistrer la date de fin
$sql = "UPDATE steps
        SET completed = 1, completed_at = NOW() 
        WHERE id='$step_id' AND task_id IN (SELECT id FROM tasks WHERE user_id='$user_id')";
mysqli_query($conn, $sql);

mysqli_close($conn);

// Redirection vers todo.php
header("Location: todo.php");
exit();
?>
