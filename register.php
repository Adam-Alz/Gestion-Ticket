<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'connect.php';
    $bdd = connect();

    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $mail = $_POST['mail'];
    // Hachage du mot de passe - C'EST L'ÉTAPE LA PLUS IMPORTANTE
    $password_hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = 'user'; // ou 'user'

    try {
        $sql = "INSERT INTO users (first_name, last_name, mail, password, role) VALUES (?, ?, ?, ?, ?)";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$first_name, $last_name, $mail, $password_hash, $role]);
        echo "<h1>Utilisateur créé avec succès !</h1>";
        echo "<p>Vous pouvez maintenant vous connecter sur la page de <a href='index.php'>connexion</a>.</p>";
    } catch (PDOException $e) {
        die("Erreur lors de la création de l'utilisateur : " . $e->getMessage());
    }
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Créer un utilisateur de test</title>
    <link rel="stylesheet" href="styles.css"> <!-- Réutiliser le style de login -->
</head>
<body>
    <div class="login-container">
        <h1>Créer un compte</h1>
        <form method="POST">
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="first_name" required>
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="last_name" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="mail" required>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="sign-in-button">Créer le compte</button>
        </form>
    </div>
</body>
</html>
