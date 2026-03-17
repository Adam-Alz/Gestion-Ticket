<?php
// Démarrer la session au tout début du fichier
session_start();

// Protection de la page
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

require 'connect.php'; 
$bdd = connect();

$ticket_id_from_url = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Traitement des actions (formulaires POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Action : Mettre à jour le statut
    if (isset($_POST['update_status'])) {
        $ticket_id  = isset($_POST['ticket_id']) ? (int)$_POST['ticket_id'] : 0;
        $new_status = isset($_POST['new_status']) ? $_POST['new_status'] : '';
        $allowed_statuses = ['Ouvert', 'En cours', 'Résolu'];

        if ($ticket_id > 0 && in_array($new_status, $allowed_statuses)) {
            try {
                $sql = "UPDATE tickets SET status = ? WHERE id = ?";
                $stmt = $bdd->prepare($sql);
                $stmt->execute([$new_status, $ticket_id]);
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Le statut a été mis à jour avec succès !'];
            } catch (PDOException $e) {
                $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Erreur lors de la mise à jour.'];
            }
        } else {
            $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Données invalides.'];
        }
    }

    // Action : S'assigner le ticket
    if (isset($_POST['assign_to_me'])) {
        $ticket_id = isset($_POST['ticket_id']) ? (int)$_POST['ticket_id'] : 0;
        $user_id_to_assign = $_SESSION['user_id'];

        if ($ticket_id > 0 && $user_id_to_assign > 0) {
            try {
                $sql = "UPDATE tickets SET assigned_id = ? WHERE id = ?";
                $stmt = $bdd->prepare($sql);
                $stmt->execute([$user_id_to_assign, $ticket_id]);
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Vous vous êtes assigné ce ticket avec succès !'];
            } catch (PDOException $e) {
                $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Erreur lors de l\'assignation.'];
            }
        } else {
            $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Données invalides pour l\'assignation.'];
        }
    }

    header('Location: ' . $_SERVER['PHP_SELF'] . '?id=' . $ticket_id_from_url);
    exit();
}


// --- 1. Récupération des données principales du ticket ---
if ($ticket_id_from_url <= 0) { die("ID de ticket invalide."); }

$sql = "SELECT t.*, u.first_name AS creator_first, u.last_name AS creator_last, u.mail AS creator_email, a.first_name AS assigned_first, a.last_name AS assigned_last FROM tickets t JOIN users u ON t.user_id = u.id LEFT JOIN users a ON t.assigned_id = a.id WHERE t.id = ?";
$stmt = $bdd->prepare($sql);
$stmt->execute([$ticket_id_from_url]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) { die("Ticket non trouvé."); }

// --- 2. Récupération des images associées au ticket ---
$sql_images = "SELECT file_path FROM ticket_images WHERE ticket_id = ?";
$stmt_images = $bdd->prepare($sql_images);
$stmt_images->execute([$ticket_id_from_url]);
$ticket_images = $stmt_images->fetchAll(PDO::FETCH_ASSOC);


// Fonctions utiles
function formatDate($date) { return (new DateTime($date))->format('d F Y'); }
function getInitials($f, $l) { return (!empty($f) ? strtoupper(substr($f, 0, 1)) : '') . (!empty($l) ? strtoupper(substr($l, 0, 1)) : ''); }
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text); $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text); $text = preg_replace('~[^-\w]+~', '', $text); $text = trim($text, '-'); $text = preg_replace('~-+~', '-', $text); $text = strtolower($text); return empty($text) ? 'n-a' : $text;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket #<?= htmlspecialchars($ticket['id']) ?></title>
    <link rel="stylesheet" href="vt-style.css">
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

        <div class="header">
            <h1><?= htmlspecialchars($ticket['title']) ?></h1>
            <p>Ticket #<?= htmlspecialchars($ticket['id']) ?> • Créé le <?= formatDate($ticket['creation_date']) ?></p>
        </div>

        <div class="content-wrapper">
            <div class="main-content">
                <div class="section">
                    <h2>Description</h2>
                    <p><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
                </div>

                <div class="section">
                    <h2>Contexte Technique et Reproduction</h2>
                    <?php if (!empty($ticket['technical_context'])): ?>
                        <p><?= nl2br(htmlspecialchars($ticket['technical_context'])) ?></p>
                    <?php else: ?>
                        <p><em>Aucune information technique supplémentaire n'a été fournie.</em></p>
                    <?php endif; ?>
                </div>

                <!-- Section pour afficher les images jointes -->
                <div class="section attachments-section">
                    <h2>Pièces Jointes</h2>
                    <?php if (!empty($ticket_images)): ?>
                        <div class="attachments-grid">
                            <?php foreach ($ticket_images as $image): ?>
                                <a href="<?= htmlspecialchars($image['file_path']) ?>" target="_blank" class="attachment-item">
                                    <img src="<?= htmlspecialchars($image['file_path']) ?>" alt="Pièce jointe du ticket">
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p><em>Aucune pièce jointe pour ce ticket.</em></p>
                    <?php endif; ?>
                </div>

            </div>

            <div class="sidebar">
                <div class="card ticket-info">
                    <h2>Informations sur le Ticket</h2>
                    <p><strong>Catégorie:</strong> <span><?= htmlspecialchars($ticket['categorie']) ?></span></p>
                    <p><strong>Statut Actuel:</strong> <span class="status-badge <?= slugify($ticket['status']) ?>"><?= htmlspecialchars($ticket['status']) ?></span></p>
                    <p><strong>Créé Par:</strong></p>
                    <div class="user-detail">
                        <div class="avatar bg-blue"><?= getInitials($ticket['creator_first'], $ticket['creator_last']) ?></div>
                        <div>
                            <p><strong><?= htmlspecialchars($ticket['creator_first'] . ' ' . $ticket['creator_last']) ?></strong></p>
                            <p><?= htmlspecialchars($ticket['creator_email']) ?></p>
                        </div>
                    </div>
                    <p><strong>Priorité:</strong> <span class="priority <?= slugify($ticket['priority']) ?>"><?= htmlspecialchars($ticket['priority']) ?></span></p>
                    <p><strong>Assigné À:</strong></p>
                    <?php if ($ticket['assigned_first']): ?>
                        <div class="user-detail">
                             <div class="avatar bg-purple"><?= getInitials($ticket['assigned_first'], $ticket['assigned_last']) ?></div>
                            <div>
                                <p><strong><?= htmlspecialchars($ticket['assigned_first'] . ' ' . $ticket['assigned_last']) ?></strong></p>
                                <p>Support Technique</p>
                            </div>
                        </div>
                    <?php else: ?>
                        <span>Non assigné</span>
                    <?php endif; ?>
                </div>

                <div class="card actions">
                    <h2>Actions</h2>
                    <form method="POST" action="">
                        <p>Modifier le statut</p>
                        <select class="status-select" name="new_status">
                            <option value="Ouvert" <?= ($ticket['status'] == 'Ouvert') ? 'selected' : '' ?>>Ouvert</option>
                            <option value="En cours" <?= ($ticket['status'] == 'En cours') ? 'selected' : '' ?>>En cours</option>
                            <option value="Résolu" <?= ($ticket['status'] == 'Résolu') ? 'selected' : '' ?>>Résolu</option>
                        </select>
                        <input type="hidden" name="ticket_id" value="<?= htmlspecialchars($ticket['id']) ?>">
                        <button type="submit" name="update_status" class="btn btn-primary">Mettre à jour</button>
                    </form>
                    <hr>
                    <form method="POST" action="">
                        <input type="hidden" name="ticket_id" value="<?= htmlspecialchars($ticket['id']) ?>">
                        <?php if ($ticket['assigned_id'] != $_SESSION['user_id']): ?>
                            <button type="submit" name="assign_to_me" class="btn btn-secondary">Assigner à Moi</button>
                        <?php else: ?>
                            <p><em>Vous êtes déjà assigné à ce ticket.</em></p>
                        <?php endif; ?>
                    </form>
                    <button type="button" class="btn btn-primary" onclick="window.location.href='dashboard.php'">Retour au Dashboard</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>