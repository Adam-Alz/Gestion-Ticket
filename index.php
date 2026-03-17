<?php
// Démarrer la session au tout début du fichier. C'est indispensable.
session_start();

// Si l'utilisateur est déjà connecté, on le redirige vers le tableau de bord.
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

// Variable pour stocker les messages d'erreur
$error_message = '';

// On vérifie si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    require 'connect.php';
    $bdd = connect();

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    if (empty($email) || empty($password)) {
        $error_message = 'Veuillez remplir tous les champs.';
    } else {
        $sql = "SELECT id, first_name, last_name, password, role FROM users WHERE mail = ?";
        $stmt = $bdd->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
            $_SESSION['user_role'] = $user['role'];

            header('Location: dashboard.php');
            exit();

        } else {
            $error_message = 'L\'adresse e-mail ou le mot de passe est incorrect.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Support - Connexion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/f/f1/Logo_usuel_bleuBD.jpg/500px-Logo_usuel_bleuBD.jpg" alt="Logo">
            <img src="logo/logo.png" alt="oui" >
        </div>
        <h1>Bienvenue</h1>
        <p class="subtitle">Veuillez vous connecter à votre compte</p>

        <?php
        if (!empty($error_message)) {
            echo '<p class="error-message">' . htmlspecialchars($error_message) . '</p>';
        }
        ?>

        <form action="index.php" method="POST">
            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <input type="email" id="email" name="email" placeholder="Saisissez votre adresse e-mail" required>
            </div>
            
            <!-- MODIFICATION : Structure HTML simplifiée et plus robuste -->
            <div class="form-group password-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="Saisissez votre mot de passe" required>
                <span class="password-toggle" onclick="togglePasswordVisibility()"> 
                    <i class="fas fa-eye"></i>
                </span>
            </div>

            <div class="remember-forgot">
                <div class="remember-me"></div>
                <a href="#" class="forgot-password" onclick="showForgotPasswordHelp(event)">Mot de passe oublié ?</a>
            </div>

            <button type="submit" class="sign-in-button">Se connecter</button>
        </form>

        <div id="forgot-password-help" class="forgot-password-message" style="display: none;">
            Pour réinitialiser votre mot de passe, veuillez contacter le support technique à l'adresse suivante : 
            <a href="mailto:sebastien.vingalalon@univ-evry.fr">sebastien.vingalalon@univ-evry.fr</a>.
        </div>
    </div>

    <script>
function togglePasswordVisibility() {
    const passwordField = document.getElementById('password');
    const toggleIcon = document.querySelector('.password-toggle i');

    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        // N'ajoutez plus ni ne supprimez de classe ici
        toggleIcon.classList.remove('fa-eye');
        toggleIcon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        // N'ajoutez plus ni ne supprimez de classe ici
        toggleIcon.classList.remove('fa-eye-slash');
        toggleIcon.classList.add('fa-eye');
    }
}

function showForgotPasswordHelp(event) {
    event.preventDefault(); 
    const helpMessage = document.getElementById('forgot-password-help');
    if (helpMessage.style.display === 'none') {
        helpMessage.style.display = 'block';
    } else {
        helpMessage.style.display = 'none';
    }
}
</script>
</body>
</html>