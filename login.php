<?php
session_start();
require_once 'classes/User.php';   
require_once 'includes/db_utils.php';
require_once 'includes/constants.php';

$db = new Database();
$message = '';
$message_type = '';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
} elseif (isset($_COOKIE['user_id'])) {

    $userId = intval($_COOKIE['user_id']);
    $user = $db->getUserById($userId);

    if ($user) {
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['username'] = $user->getUsername();
        $_SESSION['role'] = $user->getRole();

        if ($user->getRole() === 'admin') {
            header("Location: dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    $user = $db->checkLogin($username, $password);

    if ($user instanceof User) {
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['username'] = $user->getUsername();
        $_SESSION['role'] = $user->getRole();

        if ($remember) {
            setcookie('user_id', $user->getId(), time() + (60*60*24), "/");
        } else {
            if (isset($_COOKIE['user_id'])) {
                setcookie("user_id","",time() - 3600, "/");
            }
        }
        
        if ($user->getRole() === 'admin') {
            header("Location: dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $message = "Pogrešno korisničko ime ili lozinka.";
        $message_type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Prijava</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="register-page">
<div class="register-container">
    <h2>Prijava korisnika</h2>

    <?php if ($message) { echo '<p class="' . htmlspecialchars($message_type) . '">' . htmlspecialchars($message) . '</p>';}?>

    <form method="POST" action="">
        <label>Korisničko ime:</label>
        <?php echo '<input type="text" name="username" required value="' . (isset($username) ? htmlspecialchars($username) : '') . '">'; ?>

        <label>Lozinka:</label>
        <input type="password" name="password" required>

        <label>
            <input type="checkbox" name="remember"> Zapamti me
        </label>

        <button type="submit">Prijavi se</button>
        <a href="index.php" class="btn-home">Početna stranica</a>
    </form>
    <br>
    <p>Nemate nalog? <a href="register.php">Registrujte se</a></p>
</div>
</body>
</html>