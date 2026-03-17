<?php
// Vérifie si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupère les données du formulaire
    $email = $_POST['email'];
    $password = $_POST['password'];
    $remember_me = isset($_POST['remember_me']) ? true : false;

    // Ici, vous ajouteriez la logique de vérification des identifiants.
    // Par exemple, interroger une base de données.
    // Pour cet exemple, nous allons simplement afficher les données.

    echo "<h2>Connexion Tentée :</h2>";
    echo "<p>Email: " . htmlspecialchars($email) . "</p>";
    echo "<p>Mot de passe: " . htmlspecialchars($password) . "</p>";
    echo "<p>Se souvenir de moi: " . ($remember_me ? "Oui" : "Non") . "</p>";

    // Exemple de redirection après connexion réussie (ou échec)
    header("Location: dashboard.php");
    // exit();
} else {
    // Si la page est accédée directement sans soumission de formulaire
    echo "<p>Accès non autorisé.</p>";
}
?>