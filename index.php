<?php
require_once 'includes/db_utils.php';
require_once 'classes/Dog.php'; 
require_once 'classes/User.php';
require_once 'classes/Shelter.php';
session_start();

$db = new Database();

if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    header("Location: dashboard.php");
    exit;
}

$breed = $_GET['breed'] ?? '';
$gender = $_GET['gender'] ?? '';
$status = $_GET['status'] ?? 'available';

$dogs = $db->getDogs($breed, $gender, $status);
$allBreeds = $db->getAllBreeds();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Početna</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <main>
        <form method="GET" class="filter-form">
            <div class="filter-group">
                <label>Rasa:</label>
                <select name="breed" id="breed">
                    <option value="">Sve</option>
                    <?php foreach($allBreeds as $b): ?>
                        <option value="<?= htmlspecialchars($b) ?>" <?= ($breed == $b)?'selected':'' ?>>
                            <?= htmlspecialchars($b) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="filter-group">
                <label for="gender">Pol:</label>
                <select name="gender" id="gender">
                    <option value="">Sve</option>
                    <option value="male" <?= $gender=='male'?'selected':'' ?>>Muški</option>
                    <option value="female" <?= $gender=='female'?'selected':'' ?>>Ženski</option>
                </select>
            </div>

            <div class="filter-group">
                <label for="status">Status:</label>
                <select name="status" id="status">
                    <option value="">Sve</option>
                    <option value="available" <?= $status=='available'?'selected':'' ?>>Dostupan</option>
                    <option value="adopted" <?= $status=='adopted'?'selected':'' ?>>Udomljen</option>
                </select>
            </div>

            <div class="filter-buttons">
                <button type="submit" class="btn">Filtriraj</button>
                <a href="index.php" class="btn btn-reset">Reset</a>
            </div>
        </form> 

        <div class="dogs-grid">
            <?php
            if (count($dogs) === 0) {
                echo "<p>Nema rezultata.</p>";
            } else {
                foreach($dogs as $dog): 
            ?>
                <div class="dog-card">
                    <?php if(!empty($dog->getImage())): ?>
                        <img src="<?= htmlspecialchars($dog->getImage()) ?>" class="dog-image">
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($dog->getName()) ?></h3>
                    <p>Rasa: <?= htmlspecialchars($dog->getBreed()) ?></p>
                    <p>Starost: <?= htmlspecialchars($dog->getAge()) ?> god.</p>

                    <?php if($dog->getShelterName()): ?>
                        <p><strong>Sklonište:</strong> <?= htmlspecialchars($dog->getShelterName()) ?></p>
                    <?php endif; ?>

                    <a href="dog.php?id=<?= $dog->getId() ?>" class="btn"> Detaljnije </a>
                </div>
            <?php
                endforeach;
            }
            ?>
        </div>
    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>