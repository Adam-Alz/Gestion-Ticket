<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Créer un Nouveau Ticket</title>
    <link rel="stylesheet" href="ct-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="card">
        <div class="card-header">
            <i class="fa-solid fa-ticket-alt"></i>
            <h2>Créer un Nouveau Ticket</h2>
        </div>
        <p class="description">Remplissez les informations ci-dessous pour créer un nouveau ticket de support. Tous les champs marqués d'un astérisque (*) sont obligatoires.</p>

        <form action="ct-success.php" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="ticket_title">Titre du ticket <span class="required">*</span></label>
                <div class="input-icon-wrapper">
                    <i class="fa-solid fa-tag icon"></i>
                    <input type="text" id="ticket_title" name="ticket_title" placeholder="Entrez le titre du ticket" required>
                </div>
            </div>

            <div class="form-group">
                <label for="category">Catégorie <span class="required">*</span></label>
                <div class="select-wrapper">
                    <select id="category" name="category" required>
                        <option value="" disabled selected>Sélectionnez une catégorie</option>
                        <option value="Téléphonie">Téléphonie</option>
                        <option value="Réseau">Réseau</option>
                        <option value="Matériel">Matériel</option>
                        <option value="Autre">Autre</option>
                    </select>
                    <i class="fa-solid fa-chevron-down select-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="priority">Priorité <span class="required">*</span></label>
                <div class="select-wrapper">
                    <select id="priority" name="priority" required>
                        <option value="" disabled selected>Sélectionnez une priorité</option>
                        <option value="Faible">Faible</option>
                        <option value="Moyenne">Moyenne</option>
                        <option value="Haute">Haute</option>
                        <option value="Urgente">Urgente</option>
                    </select>
                    <i class="fa-solid fa-chevron-down select-icon"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="detailed_description">Description détaillée <span class="required">*</span></label>
                <div class="textarea-wrapper">
                    <textarea id="detailed_description" name="detailed_description" placeholder="Décrivez votre problème ou votre demande en détail." minlength="20" required></textarea>
                    <i class="fa-solid fa-paperclip textarea-icon"></i>
                </div>
                <small class="hint">Minimum 20 caractères requis</small>
            </div>

            <div class="form-group">
                <label for="technical_context">Contexte Technique et Étapes de Reproduction (Optionnel)</label>
                <div class="textarea-wrapper">
                    <textarea id="technical_context" name="technical_context" placeholder="Veuillez fournir autant de détails que possible. Exemples : Plateforme, appareil, URL, étapes pour reproduire le problème..."></textarea>
                    <i class="fa-solid fa-gear textarea-icon"></i>
                </div>
                <small class="hint">Plus vous donnez de détails, plus vite nous pourrons vous aider.</small>
            </div>

            <!-- MODIFIÉ : Nouveau champ de sélection de fichiers stylisé -->
            <div class="form-group">
                <label for="ticket_images">Joindre des captures d'écran (Optionnel)</label>
                
                <!-- L'input est caché mais fonctionnel. Le label est ce que l'utilisateur voit. -->
                <input type="file" id="ticket_images" name="ticket_images[]" multiple accept="image/png, image/jpeg, image/gif" onchange="updateFilePreview()">
                
                <label for="ticket_images" class="file-upload-label">
                    <i class="fa-solid fa-cloud-arrow-up"></i>
                    <span>Choisir un ou plusieurs fichiers</span>
                </label>

                <!-- Ce conteneur affichera la liste des fichiers sélectionnés -->
                <div id="file-preview-container"></div>
                
                <small class="hint">Vous pouvez sélectionner plusieurs images (PNG, JPG, GIF). Max 2Mo par fichier.</small>
            </div>


            <div class="info-box">
                <i class="fa-solid fa-circle-info info-icon"></i>
                <div class="info-content">
                    <h3>Conseils pour un traitement rapide</h3>
                    <ul>
                    <li>Soyez précis dans votre description</li>
                    <li>Indiquez votre environnement (navigateur, système d'exploitation)</li>
                    <li>Joignez des captures d'écran si nécessaire</li>
                    <li>Mentionnez les étapes pour reproduire le problème</li>
                    </ul>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" name="action" value="creer" class="btn btn-primary">
                    <i class="fa-solid fa-paper-plane"></i> Créer le ticket
                </button>
                <button type="button" class="btn btn-secondary" onclick="annulerTicket()">
                    <i class="fa-solid fa-xmark"></i> Annuler
                </button>
            </div>
        </form>
    </div>

    <script>
        function annulerTicket() {
            window.location.href = "dashboard.php";
        }

        // NOUVEAU : Fonction pour mettre à jour la liste des fichiers sélectionnés
        function updateFilePreview() {
            const fileInput = document.getElementById('ticket_images');
            const previewContainer = document.getElementById('file-preview-container');
            
            // On vide le conteneur à chaque nouvelle sélection
            previewContainer.innerHTML = '';

            if (fileInput.files.length > 0) {
                // On boucle sur chaque fichier sélectionné
                for (const file of fileInput.files) {
                    // On crée un nouvel élément pour chaque fichier
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-preview-item';
                    fileItem.innerHTML = `<i class="fa-solid fa-file-image"></i> ${file.name}`;
                    
                    // On l'ajoute au conteneur
                    previewContainer.appendChild(fileItem);
                }
            }
        }
    </script>
</body>
</html>