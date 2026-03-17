<?php
// Démarrer la session au tout début
session_start();

// Sécurité : vérifier que l'utilisateur est bien connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'creer') {
    
    // --- 1. Récupération des données textuelles ---
    $ticket_title = trim($_POST['ticket_title'] ?? '');
    $detailed_description = trim($_POST['detailed_description'] ?? '');
    $technical_context = trim($_POST['technical_context'] ?? '');
    $category = $_POST['category'] ?? '';
    $priority = $_POST['priority'] ?? '';
    $status = "Ouvert";
    $user_id = $_SESSION['user_id'];

    // Si le contexte technique est vide, on le met à NULL
    $technical_context = !empty($technical_context) ? $technical_context : null;

    // --- 2. Connexion à la base de données ---
    require 'connect.php';
    $bdd = connect();

    try {
        // --- ÉTAPE A : Insérer le ticket dans la table `tickets` ---
        $stmt = $bdd->prepare("
            INSERT INTO tickets (title, description, technical_context, status, categorie, priority, user_id)
            VALUES (:title, :description, :technical_context, :status, :categorie, :priority, :user_id)
        ");
        $stmt->execute([
            ':title' => $ticket_title,
            ':description' => $detailed_description,
            ':technical_context' => $technical_context,
            ':status' => $status,
            ':categorie' => $category,
            ':priority' => $priority,
            ':user_id' => $user_id
        ]);

        // Récupérer l'ID du ticket qui vient d'être créé
        $last_ticket_id = $bdd->lastInsertId();

        // --- ÉTAPE B : Traiter les images téléversées ---
        $upload_dir = 'uploads/'; // Assurez-vous que ce dossier existe et est accessible en écriture
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Vérifier si des fichiers ont été envoyés et si le premier n'est pas une erreur "aucun fichier"
        if (isset($_FILES['ticket_images']) && $_FILES['ticket_images']['error'][0] != UPLOAD_ERR_NO_FILE) {
            $files = $_FILES['ticket_images'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];

            // Boucler sur chaque fichier envoyé
            foreach ($files['name'] as $key => $name) {
                // Vérifications de sécurité
                if ($files['error'][$key] === UPLOAD_ERR_OK) {
                    // Vérifier la taille (max 2MB)
                    if ($files['size'][$key] > 2000000) {
                        // Gérer l'erreur de taille si nécessaire, ici on l'ignore simplement
                        continue;
                    }
                    // Vérifier le type de fichier
                    if (!in_array($files['type'][$key], $allowed_types)) {
                        // Gérer l'erreur de type si nécessaire, ici on l'ignore
                        continue;
                    }

                    $tmp_name = $files['tmp_name'][$key];
                    $file_extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                    $new_file_name = 'ticket-' . $last_ticket_id . '-' . uniqid('', true) . '.' . $file_extension;
                    $destination = $upload_dir . $new_file_name;

                    // Déplacer le fichier vers sa destination finale
                    if (move_uploaded_file($tmp_name, $destination)) {
                        // Enregistrer le chemin dans la table `ticket_images`
                        $stmt_img = $bdd->prepare("INSERT INTO ticket_images (ticket_id, file_path) VALUES (?, ?)");
                        $stmt_img->execute([$last_ticket_id, $destination]);
                    }
                }
            }
        }

        // Message de succès
        $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Votre ticket a été créé avec succès !'];

    } catch (PDOException $e) {
        $_SESSION['flash_message'] = ['type' => 'error', 'message' => 'Une erreur est survenue : ' . $e->getMessage()];
    }

    // --- 3. Redirection ---
    header("Location: dashboard.php");
    exit;
} else {
    header("Location: create_ticket.php");
    exit;
}
?>