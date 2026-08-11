<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/db_utils.php';
require_once 'includes/constants.php';
require_once 'classes/User.php';

$db = new Database();

if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_id'])) {
    $user = $db->getUserById($_COOKIE['user_id']);
    
    if ($user instanceof User) {
        $_SESSION['user_id'] = $user->getId();
        $_SESSION['username'] = $user->getUsername();
        $_SESSION['role'] = $user->getRole();
    }
}
?>

<header>
    <nav class="navbar">
        <div class="logo">
            <a href="index.php"><img src="images/logo.png" alt="Udomi psa"></a>
        </div>

        <ul class="nav-links">
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] === 'user'): ?>
                    <li><a href="index.php">Početna</a></li>
                    <li><a href="requests.php">Moji zahtevi</a></li>
                <?php endif; ?>
            <?php endif; ?>
        </ul>

        <div class="login">
            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="user-info">
                    <span class="username"><?= htmlspecialchars($_SESSION['username']) ?></span>
                    <a href="logout.php" class="btn-logout">Odjava</a>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn-login">Prijava</a>
                <a href="register.php" class="btn-register">Registracija</a>
            <?php endif; ?>
        </div>
    </nav>
</header>