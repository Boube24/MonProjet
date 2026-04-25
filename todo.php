<?php
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Connexion à la base de données
$conn = mysqli_connect("localhost", "root", "", "stage");
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Tri (ASC/DESC)
$order = (isset($_GET['order']) && $_GET['order'] === 'ASC') ? 'ASC' : 'DESC';

// Utilisateur courant
$user_id = $_SESSION['user_id'];

// Recherche (GET)
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$search = isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '';


// ----- AJOUT (POST séparé) -----
if (isset($_POST['add_task']) && !empty(trim($_POST['new_task']))) {
    $task = mysqli_real_escape_string($conn, trim($_POST['new_task']));
    mysqli_query($conn, "INSERT INTO tasks (user_id, task, created_at) VALUES ('$user_id', '$task', NOW())");

    // On revient sur la liste en conservant tri + recherche
    $back_order  = isset($_POST['order']) ? $_POST['order'] : $order;
    $back_search = isset($_POST['q']) ? $_POST['q'] : $search;
    header("Location: todo.php?order=" . urlencode($back_order) . "&q=" . urlencode($back_search));
    exit();
}

// ------------------ PAGINATION ------------------
$resultats_par_page = 5;
$page   = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $resultats_par_page;

// Compter le total
$sql_count = "SELECT COUNT(*) as total FROM tasks WHERE user_id='$user_id'";
if ($search !== '') {
    $esc = mysqli_real_escape_string($conn, $search);
    $sql_count .= " AND task LIKE '%$esc%'";
}
$res_count   = mysqli_query($conn, $sql_count);
$row_count   = mysqli_fetch_assoc($res_count);
$total_tasks = (int)$row_count['total'];
$total_pages = max(1, (int)ceil($total_tasks / $resultats_par_page));
if ($page > $total_pages) $page = $total_pages;
$offset = ($page - 1) * $resultats_par_page;

// Requête listée (avec recherche + tri + pagination)
$sql_tasks = "SELECT * FROM tasks WHERE user_id='$user_id'";
if ($search !== '') {
    $esc = mysqli_real_escape_string($conn, $search);
    $sql_tasks .= " AND task LIKE '%$esc%'";
}
$sql_tasks .= " ORDER BY created_at $order LIMIT $resultats_par_page OFFSET $offset";
$result_tasks = mysqli_query($conn, $sql_tasks);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ma To-Do List</title>
<style>
/* BASE */
body {
    font-family: "Andalus", Arial, sans-serif;
    background: #f4f7f8;
    margin: 0;
    padding: 0;
}
a { text-decoration:none; }

/* HEADER */
header {
    background: #4b2950;
    color: white;
    padding: 20px 50px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
header h1 { margin:0; font-size:24px; }
.logout-btn {
    background: #fff;
    color: #4b2950;
    padding:8px 18px;
    border-radius:20px;
    font-weight:bold;
    transition:0.3s;
}
.logout-btn:hover { background:#e6e6e6; }

/* CONTAINER */
.container {
    max-width: 900px;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(238, 232, 232, 0.93);
}
h2 { text-align: center; margin-bottom: 25px; }

/* FORMULAIRES */
.forms { display:flex; gap:10px; margin-bottom: 15px; flex-wrap: wrap; }
form.inline { display:flex; gap:5px; flex:1; min-width: 60px; }
form.inline input[type="text"] {
    flex:1; padding:10px; border-radius:5px; border:1px solid #ccc; font-size:16px;
}
form.inline button {
    padding:3px 5px; border:none; background:rgba(39, 16, 43, 0.93);; color:white;
    border-radius:5px; cursor:pointer; transition:0.3s;
}
form.inline button:hover { background:#2f1833; }

/* TABLEAU */
table { width:100%; border-collapse:collapse; margin-top:20px; }
th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
th { background:#4b2950; color:white; }
tr:nth-child(even) { background:#f9f9f9; }
.completed { text-decoration: line-through; color: gray; }
.step { padding-left:20px; font-size:14px; color:#555; }
.step.completed { color: green; text-decoration: line-through; }
.step-form { display:flex; margin-top:5px; }
.step-form input[type="text"] { flex:1; font-size:14px; padding:5px; }
.step-form button { font-size:14px; padding:5px 10px; }

/* LIENS TRIER PAR DATE */
.sort-link {
    color: #4b2950;
    font-weight: bold;
    text-decoration: none;
    padding: 3px 8px;
    border-radius: 8px;
    transition: background 0.3s, color 0.3s;
}
.sort-link:hover { background: #4b2950; color: white; }

/* BOUTON EXPORT */
.export-btn {
    background: #2d6345ff; color:white; padding:5px 8px; border-radius:8px; text-decoration:none;
}

/* PAGINATION */
.pagination { margin-top:20px; text-align:center; }
.pagination a, .pagination strong {
    margin: 0 5px; padding: 6px 12px; border-radius: 5px; text-decoration: none; font-weight: bold;
    color: #502930ff; border: 1px solid #4b2950;
}
.pagination a:hover { background: #4b2950; color: white; }
.pagination strong { background: #4b2950; color: white; }
</style>
</head>
<body>

<header>
    <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['user_nom']); ?> !</h1>
    <a href="logout.php" class="logout-btn">Déconnexion</a>
</header>

<div class="container">
    <h2>Ma To-Do List</h2>

    <!-- Formulaires séparés -->
    <div class="forms">
        <!-- Ajouter (POST) -->
        <form method="POST" action="todo.php" class="inline">
            <input type="hidden" name="order" value="<?php echo $order; ?>">
            <input type="hidden" name="q" value="<?php echo htmlspecialchars($search); ?>">
            <input type="text" name="new_task" placeholder="Nouvelle tâche" required>
            <button type="submit" name="add_task">➕ Ajouter</button>
        </form>

        <!-- Rechercher (GET) -->
        <form method="GET" action="todo.php" class="inline">
            <input type="text" name="q" placeholder="Rechercher une tâche"
                   value="<?php echo htmlspecialchars($search); ?>">
            <input type="hidden" name="order" value="<?php echo $order; ?>">
            <button type="submit" name="search_btn">🔍 Rechercher</button>
        </form>
    </div>

    <!-- Filtre ASC/DESC (conserve la recherche) -->
    <div style="margin-bottom:15px;">
        Trier par date :
        <a href="todo.php?order=DESC&q=<?php echo urlencode($search); ?>" class="sort-link">DESC</a> |
        <a href="todo.php?order=ASC&q=<?php echo urlencode($search); ?>" class="sort-link">ASC</a>
    </div>

    <!-- Bouton Export -->
    <div style="margin-bottom:15px; text-align:right;">
        <a href="export_excel.php?q=<?php echo urlencode($search); ?>&order=<?php echo $order; ?>" class="export-btn">📥 Exporter en Excel</a>
    </div>

    <!-- Tableau des tâches -->
    <table>
        <tr>
            <th>Tâche</th>
            <th>Date de création</th>
            <th>Date de fin</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>

        <?php while($task = mysqli_fetch_assoc($result_tasks)): ?>
        <tr>
            <td class="<?php echo $task['completed'] ? 'completed' : ''; ?>">
                <?php echo htmlspecialchars($task['task']); ?>

                <!-- Étapes de la tâche -->
                <?php
                $task_id = (int)$task['id'];
                $steps_result = mysqli_query($conn, "SELECT * FROM steps WHERE task_id='$task_id' ORDER BY created_at ASC");
                while($step = mysqli_fetch_assoc($steps_result)):
                ?>
                    <div class="step <?php echo $step['completed'] ? 'completed' : ''; ?>">
                        <?php echo htmlspecialchars($step['titre']); ?>
                        <?php if(!$step['completed']): ?>
                            <a href="complete_step.php?id=<?php echo (int)$step['id']; ?>">✔</a>
                        <?php endif; ?>
                        <a href="delete_step.php?id=<?php echo (int)$step['id']; ?>">🗑</a>
                    </div>
                <?php endwhile; ?>

                <!-- Ajouter étape -->
                <form method="POST" action="add_step.php" class="step-form">
                    <input type="hidden" name="task_id" value="<?php echo (int)$task['id']; ?>">
                    <input type="text" name="titre" placeholder="Nouvelle étape" required>
                    <button type="submit" style="background:#4b2950; color:white; border:none; border-radius:5px; padding:5px 10px; cursor:pointer;">
                        Ajouter
                    </button>
                </form>
            </td>
            <td><?php echo htmlspecialchars($task['created_at']); ?></td>
            <td><?php echo $task['completed_at'] ? htmlspecialchars($task['completed_at']) : '-'; ?></td>
            <td><?php echo $task['completed'] ? 'Terminée' : 'En cours'; ?></td>
            <td>
                <?php if(!$task['completed']): ?>
                    <a href="complete_task.php?id=<?php echo (int)$task['id']; ?>">✔</a>
                <?php endif; ?>
                <a href="delete_task.php?id=<?php echo (int)$task['id']; ?>">🗑</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <!-- Affichage info pagination -->
    <p>Page <?php echo $page; ?> sur <?php echo $total_pages; ?></p>

    <!-- Pagination -->
    <div class="pagination">
        <?php if ($total_pages > 1): ?>
            <?php if ($page > 1): ?>
                <a href="todo.php?page=<?php echo $page-1; ?>&order=<?php echo $order; ?>&q=<?php echo urlencode($search); ?>">⬅ Précédent</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $page): ?>
                    <strong><?php echo $i; ?></strong>
                <?php else: ?>
                    <a href="todo.php?page=<?php echo $i; ?>&order=<?php echo $order; ?>&q=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <a href="todo.php?page=<?php echo $page+1; ?>&order=<?php echo $order; ?>&q=<?php echo urlencode($search); ?>">Suivant ➡</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>

</div>
</body>
</html>
