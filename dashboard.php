<?php
// Démarrer la session au tout début du fichier
session_start();

// Protection de la page : si l'utilisateur n'est pas connecté, on le renvoie à la page de connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require 'connect.php';
$bdd = connect();

// --- GESTION DES ACTIONS (POST) ---
// On traite la suppression avant d'afficher le reste de la page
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
    // Rediriger vers la même page pour voir la liste mise à jour et le message
    header('Location: dashboard.php');
    exit();
}


// Fonctions utiles
function statusClass($status) { $map = ['Ouvert' => 'open', 'En cours' => 'in-progress', 'Résolu' => 'resolved']; return $map[$status] ?? 'open'; }
function priorityClass($priority) { $map = ['Urgente' => 'urgent', 'Haute' => 'high', 'Moyenne' => 'medium', 'Faible' => 'low']; return $map[$priority] ?? 'medium'; }
function getInitialsFromName($name) {
    $parts = explode(' ', trim($name)); $initials = '';
    if (isset($parts[0])) { $initials .= strtoupper(substr($parts[0], 0, 1)); }
    if (count($parts) > 1) { $initials .= strtoupper(substr(end($parts), 0, 1)); }
    return $initials ?: '?';
}

// Récupération des données pour l'affichage
$tickets_count = $bdd->query("SELECT count(id) FROM tickets")->fetchColumn();
$ticket_open_count = $bdd->query("SELECT count(id) FROM tickets WHERE status = 'Ouvert'")->fetchColumn();
$ticket_InProgress_count = $bdd->query("SELECT count(id) FROM tickets WHERE status = 'En cours'")->fetchColumn();
$ticket_Resolved_count = $bdd->query("SELECT count(id) FROM tickets WHERE status = 'Résolu'")->fetchColumn();
$sql_recent_tickets = "SELECT t.*, creator.first_name AS creator_first, creator.last_name AS creator_last, assignee.first_name AS assignee_first, assignee.last_name AS assignee_last FROM tickets t JOIN users creator ON t.user_id = creator.id LEFT JOIN users assignee ON t.assigned_id = assignee.id ORDER BY t.creation_date DESC LIMIT 6";
$resultat_recent_tickets = $bdd->query($sql_recent_tickets);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style-dashboard.css">
</head>
<body>
    <div class="main-content">
        <header class="header"></header>

        <main class="page-content">
            
            <?php
            // Affichage des messages de notification
            if (isset($_SESSION['flash_message'])) {
                $flash = $_SESSION['flash_message'];
                echo '<div class="flash-message ' . htmlspecialchars($flash['type']) . '">' . htmlspecialchars($flash['message']) . '</div>';
                unset($_SESSION['flash_message']);
            }
            ?>

            <div class="breadcrumb"></div>

            <div class="dashboard-header">
                <div>
                    <h1>Dashboard</h1>
                </div>
                <div class="logo">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/Logo_usuel_bleuBD.jpg/500px-Logo_usuel_bleuBD.jpg" alt="logo">
                </div>
                <div class="user-profile">
                    <div class="avatar"><?= getInitialsFromName($_SESSION['user_name']) ?></div>
                    <div class="user-info">
                        <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
                        <span><?= htmlspecialchars($_SESSION['user_role']) ?></span>
                    </div>
                    <a href="logout.php" class="logout-button" title="Se déconnecter"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card total"><div class="top-row"><span class="title">Total Tickets</span><div class="icon-wrapper"><i class="fas fa-ticket-alt"></i></div></div><div class="bottom-row"><div class="value"><?= $tickets_count; ?></div><div class="change positive"><!--+12% from last month--></div></div></div>
                <div class="stat-card open"><div class="top-row"><span class="title">Ouvert</span><div class="icon-wrapper"><i class="fas fa-exclamation-triangle"></i></div></div><div class="bottom-row"><div class="value"><?= $ticket_open_count; ?></div><div class="change positive"><!--+5 new today--></div></div></div>
                <div class="stat-card progress"><div class="top-row"><span class="title">En cours</span><div class="icon-wrapper"><i class="fas fa-hourglass-half"></i></div></div><div class="bottom-row"><div class="value"><?= $ticket_InProgress_count; ?></div><div class="change negative"><!---8 from yesterday--></div></div></div>
                <div class="stat-card resolved"><div class="top-row"><span class="title">Résolu</span><div class="icon-wrapper"><i class="fas fa-check-circle"></i></div></div><div class="bottom-row"><div class="value"><?= $ticket_Resolved_count; ?></div><div class="change positive"><!--+23 resolved today--></div></div></div>
            </div>

            <button class="create-ticket-button" onclick="window.location.href='create_ticket.php'">
                <i class="fas fa-plus"></i> Créer un ticket
            </button>

            <div class="recent-tickets-section">
                <div class="section-header">
                    <h2>Tickets récents</h2>
                    <a href="tickets.php">Voir tous les tickets <i class="fas fa-arrow-right"></i></a>
                </div>
                <table class="tickets-table">
                    <thead>
                        <tr>
                            <th>Ticket ID</th><th>Titre</th><th>Statut</th><th>Priorité</th><th>Date</th><th>Créateur</th><th>Assigné à</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($ticket = $resultat_recent_tickets->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>";
                            echo "<td>#TK-" . htmlspecialchars($ticket['id']) . "</td>";
                            echo "<td>" . htmlspecialchars($ticket['title']) . "</td>";
                            echo "<td><span class='status-badge " . statusClass($ticket['status']) . "'>" . htmlspecialchars($ticket['status']) . "</span></td>";
                            echo "<td><span class='priority-badge " . priorityClass($ticket['priority']) . "'>" . htmlspecialchars($ticket['priority']) . "</span></td>";
                            $date = new DateTime($ticket['creation_date']);
                            echo "<td>" . $date->format('d/m/Y') . "</td>";
                            echo "<td>" . htmlspecialchars($ticket['creator_first'] . ' ' . $ticket['creator_last']) . "</td>";
                            if (!empty($ticket['assignee_first'])) {
                                echo "<td>" . htmlspecialchars($ticket['assignee_first'] . ' ' . $ticket['assignee_last']) . "</td>";
                            } else {
                                echo "<td>Non assigné</td>";
                            }
                            echo '<td class="actions">';
                            echo '<a href="view_ticket.php?id=' . $ticket['id'] . '" class="action-icon view-icon" title="Voir le ticket"><i class="fas fa-eye"></i></a>';
                            
                            // Formulaire sécurisé pour la suppression avec confirmation JS
                            echo '
                                <form method="POST" action="dashboard.php" style="display:inline;" onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer ce ticket ?\');">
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
                        ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>