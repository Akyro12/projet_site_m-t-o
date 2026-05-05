<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "sgdb");
if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

// Déconnexion
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: test.php");
    exit();
}

// Connexion interne (au cas où quelqu’un entre depuis cette page)
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['username'], $_POST['password'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM utilisateurs WHERE username = '$username' AND password = '$password'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) === 1) {
        $_SESSION['username'] = $username;
    } else {
        $error_message = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}

// Ajout utilisateur (admin uniquement)
if (isset($_SESSION['username']) && $_SESSION['username'] === 'admin' && isset($_POST['add_user'])) {
    $new_user = mysqli_real_escape_string($conn, $_POST['new_username']);
    $new_pass = mysqli_real_escape_string($conn, $_POST['new_password']);

    $sql = "INSERT INTO utilisateurs (username, password) VALUES ('$new_user', '$new_pass')";
    if (!mysqli_query($conn, $sql)) {
        $error_message = "Erreur ajout utilisateur : " . mysqli_error($conn);
    }
}

// Supprimer utilisateur (admin uniquement, sauf protégés)
if (isset($_SESSION['username']) && $_SESSION['username'] === 'admin' && isset($_POST['delete_user'])) {
    $to_delete = $_POST['delete_user'];
    if (!in_array($to_delete, ['admin', 'utilisateur'])) {
        $sql = "DELETE FROM utilisateurs WHERE username = '$to_delete'";
        mysqli_query($conn, $sql);
    }
}

// Ajout badge
if (isset($_POST['add_badge']) && !empty($_POST['tag_rfid']) && !empty($_POST['badge_name'])) {
    $tag = mysqli_real_escape_string($conn, $_POST['tag_rfid']);
    $nom = mysqli_real_escape_string($conn, $_POST['badge_name']);
    mysqli_query($conn, "INSERT INTO log_acces (Tag_RFID, Nom_Badge) VALUES ('$tag', '$nom')");
    header("Location: test.php");
    exit();
}

// Supprimer badge
if (isset($_POST['delete_badge'])) {
    $id = intval($_POST['badge_id']);
    mysqli_query($conn, "DELETE FROM log_acces WHERE ID = $id");
    header("Location: test.php");
    exit();
}

// Requêtes affichage
$badges = mysqli_query($conn, "SELECT ID, Tag_RFID, Nom_Badge FROM log_acces");
$users = mysqli_query($conn, "SELECT username FROM utilisateurs");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Badges RFID + Gestion Utilisateurs</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php if (isset($_SESSION['username'])): ?>
        <h1>Bienvenue, <?= htmlspecialchars($_SESSION['username']) ?> !</h1>
        <form method="post">
            <button type="submit" name="logout">Déconnexion</button>
        </form>

        <!-- Formulaire ajout badge -->
        <form method="post">
            <input type="text" name="tag_rfid" placeholder="Tag RFID" required>
            <input type="text" name="badge_name" placeholder="Nom du Badge" required>
            <button type="submit" name="add_badge">Ajouter badge</button>
        </form>

        <h2>Liste des Badges</h2>
        <div class="table-wrapper">
            <table>
                <tr><th>Nom</th><th>Tag RFID</th><th>Action</th></tr>
                <?php while ($row = mysqli_fetch_assoc($badges)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['Nom_Badge']) ?></td>
                        <td><?= htmlspecialchars($row['Tag_RFID']) ?></td>
                        <td>
                            <form method="post">
                                <input type="hidden" name="badge_id" value="<?= $row['ID'] ?>">
                                <button type="submit" name="delete_badge">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <?php if ($_SESSION['username'] === 'admin'): ?>
            <h2>Gestion des Utilisateurs</h2>
            <form method="post">
                <input type="text" name="new_username" placeholder="Nom d'utilisateur" required>
                <input type="text" name="new_password" placeholder="Mot de passe" required>
                <button type="submit" name="add_user">Ajouter utilisateur</button>
            </form>

            <div class="table-wrapper">
                <table>
                    <tr><th>Nom</th><th>Action</th></tr>
                    <?php while ($u = mysqli_fetch_assoc($users)): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['username']) ?></td>
                            <td>
                                <?php if (!in_array($u['username'], ['admin', 'utilisateur'])): ?>
                                    <form method="post">
                                        <input type="hidden" name="delete_user" value="<?= $u['username'] ?>">
                                        <button type="submit">Supprimer</button>
                                    </form>
                                <?php else: ?> Protégé <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <h2>Connexion</h2>
        <?php if (isset($error_message)) echo "<p style='color:red;'>$error_message</p>"; ?>
        <form method="post">
            <label>Nom d'utilisateur :</label><br>
            <input type="text" name="username" required><br><br>
            <label>Mot de passe :</label><br>
            <input type="password" name="password" required><br><br>
            <button type="submit">Se connecter</button>
        </form>
    <?php endif; ?>
</div>
</body>
</html>

<?php mysqli_close($conn); ?>
