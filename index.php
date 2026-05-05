<?php
session_start();

// ➕ Redirection automatique si déjà connecté
if (isset($_SESSION['username'])) {
    header("Location: test.php");
    exit();
}

// Connexion à la base de données
$conn = mysqli_connect("localhost", "root", "", "sgdb");
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Connexion
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    if (!empty($_POST['username']) && !empty($_POST['password'])) {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $password = mysqli_real_escape_string($conn, $_POST['password']);

        $sql = "SELECT * FROM utilisateurs WHERE username = '$username' AND password = '$password'";
        $res = mysqli_query($conn, $sql);

        if (mysqli_num_rows($res) === 1) {
            $_SESSION['username'] = $username;
            header("Location: test.php");
            exit();
        } else {
            $error_message = "Nom d'utilisateur ou mot de passe incorrect.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Météo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Connexion</h2>
        <?php if (isset($error_message)) echo "<p style='color: red;'>$error_message</p>"; ?>
        <form method="post">
            <label>Nom d'utilisateur :</label><br>
            <input type="text" name="username" required><br><br>
            <label>Mot de passe :</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit" name="login">Se connecter</button>
        </form>
    </div>
</body>
</html>
