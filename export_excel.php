<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Connexion DB
$conn = mysqli_connect("localhost", "root", "", "stage");
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

// Définir l'entête pour Excel
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=todo_list.xls");
header("Pragma: no-cache");
header("Expires: 0");

// Générer le tableau Excel
echo "<table border='1'>";
echo "<tr>
        <th>Tache</th>
        <th>Date de creation</th>
        <th>Date de fin</th>
        <th>Statut</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . htmlspecialchars($row['task']) . "</td>";
    echo "<td>" . $row['created_at'] . "</td>";
    echo "<td>" . ($row['completed_at'] ?? '-') . "</td>";
    echo "<td>" . ($row['completed'] ? "Terminee" : "En cours") . "</td>";
    echo "</tr>";
}
echo "</table>";
exit();
?>
