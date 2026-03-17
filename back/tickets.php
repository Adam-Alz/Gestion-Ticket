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
        <header>
            <h1>Mes Tickets</h1>
            <p>Gérez vos demandes de support et suivez leur progression</p>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Rechercher un ticket...">
            </div>
        </header>

        <div class="filters">
            <select>
                <option>Tous les statuts</option>
                <option>Ouvert</option>
                <option>Urgent</option>
                <option>En cours</option>
                <option>Résolu</option>
            </select>
            <select>
                <option>Toutes les catégories</option>
                <option>Support Technique</option>
                <option>Facturation</option>
                <option>Demande de Fonctionnalité</option>
                <option>Bug Report</option>
            </select>
            <input type="text" placeholder="jj/mm/aaaa">
            <button class="reset-button"><i class="fas fa-redo"></i> Réinitialiser</button>
            <div class="export-button" onclick="window.location.href='dashboard.php';">
                <i class="fas fa-home"></i> Dashboard
            </div>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>TITRE</th>
                        <th>STATUT</th>
                        <th>PRIORITÉ</th> <!-- ✅ Nouvelle colonne -->
                        <th>CATÉGORIE</th>
                        <th>DATE</th>
                        <th>CRÉATEUR</th>
                        <th>ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                require 'connect.php';
                $bdd = connect();

                $sql = "
                    SELECT 
                        t.id,
                        t.title,
                        t.status,
                        t.priority,
                        t.categorie,
                        DATE_FORMAT(t.creation_date, '%d %b %Y') AS formatted_date,
                        u.first_name,
                        u.last_name
                    FROM tickets t
                    JOIN users u ON t.user_id = u.id
                    ORDER BY t.creation_date DESC
                ";

                $requete = $bdd->query($sql);

                while ($ticket = $requete->fetch(PDO::FETCH_ASSOC)) {
                    echo '<tr>';
                    echo '<td>#' . str_pad($ticket['id'], 4, '0', STR_PAD_LEFT) . '</td>';
                    echo '<td>' . htmlspecialchars($ticket['title']) . '</td>';

                    // Badge pour le statut
                    $statusClass = strtolower(str_replace([' ', 'é', 'è', 'ê', 'ë'], ['-', 'e', 'e', 'e', 'e'], $ticket['status']));
                    echo '<td><span class="status ' . $statusClass . '">' . htmlspecialchars($ticket['status']) . '</span></td>';

                    // Texte simple pour la priorité (ou ajouter un badge si tu veux)
                    // Badge de priorité (comme le statut)
                    $priorityClass = strtolower($ticket['priority']); 
                    // Exemple : "Haute" => "haute"
                    echo '<td><span class="priority ' . $priorityClass . '">' 
                    . htmlspecialchars($ticket['priority']) . '</span></td>';



                    echo '<td>' . htmlspecialchars($ticket['categorie']) . '</td>';
                    echo '<td>' . $ticket['formatted_date'] . '</td>';
                    echo '<td>' . htmlspecialchars($ticket['first_name']) . ' ' . htmlspecialchars($ticket['last_name']) . '</td>';
                    echo '<td class="actions">';
                    echo '<a href="view_ticket.php?id=' . $ticket['id'] . '" class="action-icon view-icon"><i class="fas fa-eye"></i></a>';
                    echo '<a href="#" class="action-icon delete-icon"><i class="fas fa-trash-alt"></i></a>';
                    echo '</td>';
                    echo '</tr>';
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
