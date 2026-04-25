<?php 
session_start();

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "stage";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Vérifier que le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Préparer la requête SQL sécurisée (évite l'injection SQL)
    $stmt = $conn->prepare("SELECT id, nom, password FROM user1 WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Vérifier si un utilisateur existe
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Vérifier le mot de passe hashé
        if (password_verify($password, $user['password'])) {
            // Authentification réussie
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];

            // Redirection vers la page To-Do List
            header("Location: todo.php");
            exit();
        } else {
            // Mot de passe incorrect
            $_SESSION['error'] = "Mot de passe incorrect.";
            header("Location: login.php");
            exit();
        }
    } else {
        // Utilisateur non trouvé
        $_SESSION['error'] = "Email non trouvé.";
        header("Location: login.php");
        exit();
    }

    $stmt->close();
} else {
    // Accès direct à la page → retour login
    header("Location: login.php");
    exit();
}

$conn->close();
?>
