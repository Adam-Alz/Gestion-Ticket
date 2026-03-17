<?php
// Démarrer la session au tout début du fichier pour les messages de notification
session_start();

require 'connect.php';
$bdd = connect();

// --- 1. GESTION DES ACTIONS (POST) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $ticket_id_to_delete = isset($_POST['ticket_id']) ? (int)$_POST['ticket_id'] : 0;

    if ($ticket_id_to_delete > 0) {
        try {
            $sql_delete = "DELETE FROM tickets WHERE id = ?";
            $stmt_delete = $bdd->prepare($sql_delete);
            $stmt_delete->execute([$ticket_id_to_delete]);
            $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Le ticket #' . $ticket_id_to_delete . ' a été supprimé avec succès.'];
        } catch (PDOException $e) {
            $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Erreur lors de la suppression du ticket.'];
        }
    } else {
        $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'ID de ticket invalide pour la suppression.'];
    }
    header('Location: tickets.php');
    exit();
}

// --- 2. GESTION DES FILTRES (GET) ---
$search_title = $_GET['search_title'] ?? '';
$filter_status = $_GET['filter_status'] ?? '';
$filter_priority = $_GET['filter_priority'] ?? '';
$filter_category = $_GET['filter_category'] ?? '';
$filter_date = $_GET['filter_date'] ?? '';

// --- 3. CONSTRUCTION DE LA REQUÊTE SQL DYNAMIQUE ---
$sql = "
    SELECT 
        t.id, t.title, t.status, t.priority, t.categorie, t.creation_date,
        creator.first_name AS creator_first, creator.last_name AS creator_last,
        assignee.first_name AS assignee_first, assignee.last_name AS assignee_last
    FROM tickets t
    JOIN users creator ON t.user_id = creator.id
    LEFT JOIN users assignee ON t.assigned_id = assignee.id
";
$where_clauses = [];
$params = [];
if (!empty($search_title)) { $where_clauses[] = "t.title LIKE ?"; $params[] = '%' . $search_title . '%'; }
if (!empty($filter_status)) { $where_clauses[] = "t.status = ?"; $params[] = $filter_status; }
if (!empty($filter_priority)) { $where_clauses[] = "t.priority = ?"; $params[] = $filter_priority; }
if (!empty($filter_category)) { $where_clauses[] = "t.categorie = ?"; $params[] = $filter_category; }
if (!empty($filter_date)) {
    $date_obj = DateTime::createFromFormat('d/m/Y', $filter_date);
    if ($date_obj) {
        $sql_date = $date_obj->format('Y-m-d');
        $where_clauses[] = "DATE(t.creation_date) = ?";
        $params[] = $sql_date;
    }
}
if (!empty($where_clauses)) { $sql .= " WHERE " . implode(" AND ", $where_clauses); }
$sql .= " ORDER BY t.creation_date DESC";

// --- 4. EXÉCUTION DE LA REQUÊTE ---
$stmt = $bdd->prepare($sql);
$stmt->execute($params);

// --- 5. FONCTIONS UTILES ---
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text); $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text); $text = preg_replace('~[^-\w]+~', '', $text); $text = trim($text, '-'); $text = preg_replace('~-+~', '-', $text); $text = strtolower($text); return empty($text) ? 'n-a' : $text;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Tickets</title>
    <link rel="stylesheet" href="tickets-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="container">
        <?php
        if (isset($_SESSION['flash_message'])) {
            $flash = $_SESSION['flash_message'];
            echo '<div class="flash-message ' . htmlspecialchars($flash['type']) . '">' . htmlspecialchars($flash['message']) . '</div>';
            unset($_SESSION['flash_message']);
        }
        ?>

        <form action="tickets.php" method="GET">
            <!-- ============================================================= -->
            <!-- MODIFICATION : Ajout de la div .header-title                  -->
            <!-- ============================================================= -->
            <header>
                <div class="header-title">
                    <h1>Mes Tickets</h1>
                    <!-- <p>Gérez vos demandes de support et suivez leur progression</p> -->
                </div>
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search_title" placeholder="Rechercher par titre..." value="<?= htmlspecialchars($search_title) ?>">
                </div>
            </header>
            <!-- ============================================================= -->
            <!-- FIN DE LA MODIFICATION                                        -->
            <!-- ============================================================= -->

            <div class="filters">
                <select name="filter_status">
                    <option value="">Tous les statuts</option>
                    <option value="Ouvert" <?= ($filter_status == 'Ouvert') ? 'selected' : '' ?>>Ouvert</option>
                    <option value="En cours" <?= ($filter_status == 'En cours') ? 'selected' : '' ?>>En cours</option>
                    <option value="Résolu" <?= ($filter_status == 'Résolu') ? 'selected' : '' ?>>Résolu</option>
                </select>

                <select name="filter_priority">
                    <option value="">Toutes les priorités</option>
                    <option value="Faible" <?= ($filter_priority == 'Faible') ? 'selected' : '' ?>>Faible</option>
                    <option value="Moyenne" <?= ($filter_priority == 'Moyenne') ? 'selected' : '' ?>>Moyenne</option>
                    <option value="Haute" <?= ($filter_priority == 'Haute') ? 'selected' : '' ?>>Haute</option>
                    <option value="Urgente" <?= ($filter_priority == 'Urgente') ? 'selected' : '' ?>>Urgente</option>
                </select>

                <select name="filter_category">
                    <option value="">Toutes les catégories</option>
                    <option value="Réseau" <?= ($filter_category == 'Réseau') ? 'selected' : '' ?>>Réseau</option>
                    <option value="Téléphonie" <?= ($filter_category == 'Téléphonie') ? 'selected' : '' ?>>Téléphonie</option>
                    <option value="Matériel" <?= ($filter_category == 'Matériel') ? 'selected' : '' ?>>Matériel</option>
                    <option value="Autre" <?= ($filter_category == 'Autre') ? 'selected' : '' ?>>Autre</option>
                </select>

                <input type="text" name="filter_date" placeholder="jj/mm/aaaa" value="<?= htmlspecialchars($filter_date) ?>">
                
                <button type="submit" class="apply-filters-button">Appliquer les filtres</button>

                <a href="tickets.php" class="reset-button"><i class="fas fa-redo"></i> Réinitialiser</a>
                <div class="export-button" onclick="window.location.href='dashboard.php';">
                    <i class="fas fa-home"></i> Dashboard
                </div>
                
            </div>
        </form>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>TITRE</th>
                        <th>STATUT</th>
                        <th>PRIORITÉ</th>
                        <th>CATÉGORIE</th>
                        <th>DATE</th>
                        <th>CRÉATEUR</th>
                        <th>ASSIGNÉ À</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($ticket = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<tr>';
                        echo '<td>#' . htmlspecialchars($ticket['id']) . '</td>';
                        echo '<td>' . htmlspecialchars($ticket['title']) . '</td>';
                        echo '<td><span class="status ' . slugify($ticket['status']) . '">' . htmlspecialchars($ticket['status']) . '</span></td>';
                        echo '<td><span class="priority ' . slugify($ticket['priority']) . '">' . htmlspecialchars($ticket['priority']) . '</span></td>';
                        echo '<td>' . htmlspecialchars($ticket['categorie']) . '</td>';
                        $date = new DateTime($ticket['creation_date']);
                        echo "<td>" . $date->format('d/m/Y') . "</td>";
                        echo '<td>' . htmlspecialchars($ticket['creator_first'] . ' ' . $ticket['creator_last']) . '</td>';
                        
                        if (!empty($ticket['assignee_first'])) {
                            echo '<td>' . htmlspecialchars($ticket['assignee_first'] . ' ' . $ticket['assignee_last']) . '</td>';
                        } else {
                            echo '<td>Non assigné</td>';
                        }
                        
                        echo '<td class="actions">';
                        echo '<a href="view_ticket.php?id=' . $ticket['id'] . '" class="action-icon view-icon" title="Voir le ticket"><i class="fas fa-eye"></i></a>';
                        echo '
                            <form method="POST" action="tickets.php" style="display:inline;" onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer ce ticket ? Cette action est irréversible.\');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="ticket_id" value="' . htmlspecialchars($ticket['id']) . '">
                                <button type="submit" class="action-icon delete-icon" title="Supprimer le ticket">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        ';
                        echo '</td>';
                        echo '</tr>';
                    }
                    if ($stmt->rowCount() === 0) {
                        echo '<tr><td colspan="9" style="text-align:center; padding: 20px;">Aucun ticket trouvé correspondant à vos critères.</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>