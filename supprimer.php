<?php
include("conn.php");

if (!isset($_GET['id'])) {
    header("Location: todo.php");
    exit();
}

$id = intval($_GET['id']);

// Supprimer uniquement après confirmation POST
if (isset($_POST['confirm'])) {
    if ($_POST['confirm'] === 'Oui') {
        $sql = "DELETE FROM stageur WHERE id = $id";
        $conn->query($sql);
    }
    header("Location: todo.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Supprimer la tâche</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
<style>
/* BASE */
body {
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #6a1b9a, #ab47bc);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

/* CONTAINER */
.container {
    background: white;
    padding: 50px 40px;
    border-radius: 20px;
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    text-align: center;
    max-width: 450px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.container:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.25);
}

/* TITRE ET TEXTE */
h2 {
    color: #4b2950;
    font-size: 28px;
    margin-bottom: 15px;
}
p {
    color: #555;
    font-size: 16px;
    margin-bottom: 35px;
}

/* BOUTONS */
button {
    padding: 12px 30px;
    margin: 0 10px;
    border: none;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
    font-weight: bold;
    transition: 0.3s;
}

.yes {
    background: #4b2950;
    color: white;
    box-shadow: 0 5px 15px rgba(75,41,79,0.4);
}
.yes:hover {
    background: #6a1b9a;
    box-shadow: 0 8px 20px rgba(75,41,79,0.5);
}

.no {
    background: #eee;
    color: #4b2950;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.no:hover {
    background: #ddd;
}
</style>
</head>
<body>

<div class="container">
    <h2>Confirmer la suppression</h2>
    <p>Êtes-vous sûr de vouloir supprimer cette tâche ? Cette action est irréversible.</p>
    <form method="POST">
        <button type="submit" name="confirm" value="Oui" class="yes">Oui, supprimer</button>
        <button type="submit" name="confirm" value="Non" class="no">Annuler</button>
    </form>
</div>

</body>
</html>
