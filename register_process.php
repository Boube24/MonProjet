<?php
session_start();

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stage";

$conn = mysqli_connect($servername, $username, $password, $dbname);
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Vérifier que le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    // Vérifier que le mot de passe correspond à la confirmation
    if ($password !== $password_confirm) {
        echo "Les mots de passe ne correspondent pas. <a href='register.php'>Retour</a>";
        exit();
    }

    // Vérifier si l'email existe déjà
    $sql_check = "SELECT id FROM user1 WHERE email = '$email'";
    $result = mysqli_query($conn, $sql_check);
    if (mysqli_num_rows($result) > 0) {
        echo "Cet email est déjà utilisé. <a href='register.php'>Retour</a>";
        exit();
    }

    // Hacher le mot de passe
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Insérer l'utilisateur dans la base
    $sql_insert = "INSERT INTO user1 (nom, email, password) VALUES ('$nom', '$email', '$password_hash')";
    if (mysqli_query($conn, $sql_insert)) {
        // Récupérer l'ID de l'utilisateur créé
        $user_id = mysqli_insert_id($conn);
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_nom'] = $nom;

        // Rediriger vers la page To-Do List
        header("Location: todo.php");
        exit();
    } else {
        echo "Erreur lors de l'inscription : " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
