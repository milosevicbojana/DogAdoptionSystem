<?php
session_start();
require_once 'classes/User.php';
require_once 'includes/db_utils.php';
require_once 'includes/constants.php';

$message = '';
$message_type = '';

$db = new Database();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $message = "Lozinke se ne poklapaju!";
        $message_type = "error";
    } else {
        $newUser = new User(null, $username, $email, $password, $phone, 'user');

        $result = $db->insertUser($newUser);

        if ($result) {
            $message = "Uspešno ste se registrovali! Možete se prijaviti.";
            $message_type = "success";
        } else {
            $message = "Korisničko ime ili email već postoji, ili je došlo do greške.";
            $message_type = "error";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Registracija</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="register-page">
<div class="register-container">
    <h2>Registracija korisnika</h2>

    <?php if ($message) echo '<p class="' . htmlspecialchars($message_type) . '">' . htmlspecialchars($message) . '</p>'; ?>

    <form method="POST" action="">
        <label>Korisničko ime:</label>
        <input type="text" name="username" required value="<?= isset($username) ? htmlspecialchars($username) : '' ?>">

        <label>Email:</label>
        <input type="email" name="email" required value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">

        <label>Telefon:</label>
        <input type="text" name="phone" value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>">

        <label>Lozinka:</label>
        <input type="password" name="password" required>

        <label>Ponovi lozinku:</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Registruj se</button>
        <a href="index.php" class="btn-home">Početna stranica</a>
    </form>
    <br>
    <p>Već imate nalog? <a href="login.php">Prijavite se</a></p>
</div>
</body>
</html>