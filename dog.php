<?php
session_start();
require_once 'classes/Dog.php';
require_once 'includes/db_utils.php';
require_once 'includes/constants.php';

$db = new Database();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$dogId = intval($_GET['id']);
$dog = $db->getDogById($dogId);

if (!$dog) {
    echo "<p>Pas nije pronađen.</p>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($dog->getName()) ?> - Detalji</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<?php include 'includes/header.php'; ?>

<main>
    <div class="dog-details">
        <?php if($dog->getImage()): ?>
            <img src="<?= htmlspecialchars($dog->getImage()) ?>" alt="<?= htmlspecialchars($dog->getName()) ?>" class="dog-image">
        <?php endif; ?>

        <h2><?= htmlspecialchars($dog->getName()) ?> (<?= htmlspecialchars($dog->getBreed()) ?>)</h2>

        <p><strong>Starost:</strong> <?= htmlspecialchars($dog->getAge()) ?> god.</p>
        <p><strong>Pol:</strong> <?= $dog->getGender() === 'male' ? 'Mužjak' : 'Ženka' ?></p>
        <p><strong>Veličina:</strong> <?= htmlspecialchars($dog->getSize()) ?></p>
        <p><strong>Status:</strong> <span><?= ucfirst($dog->getStatus()) ?></span> </p>
        <p><strong>Sklonište:</strong> <?= htmlspecialchars($dog->getShelterName()) ?></p>
        <p><strong>Opis:</strong> <?= htmlspecialchars($dog->getDescription()) ?></p>

        <?php if(isset($_SESSION['user_id']) && $_SESSION['role'] === 'user'): ?>
            <?php if($dog->getStatus() === 'available'): ?>
                <form method="POST" action="send_request.php" class="dog-request-form">
                    <input type="hidden" name="dog_id" value="<?= $dog->getId() ?>">
                    <textarea name="message" placeholder="Napišite poruku (opciono)" rows="3"></textarea>
                    <button type="submit" class="btn">Pošalji zahtev za udomljavanje</button>
                </form>
            <?php else: ?>
                <p><strong>Ovaj pas trenutno nije dostupan za udomljavanje.</strong></p>
            <?php endif; ?>
        <?php elseif(!isset($_SESSION['user_id'])): ?>
            <p>Morate se <a href="login.php" class="login-link">ulogovati</a> da biste poslali zahtev.</p>
        <?php endif; ?>
        
        <br>
        <a href="index.php" class="login-link">Nazad na listu</a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>