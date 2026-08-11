<?php
    session_start();
    require_once 'classes/Shelter.php';
    require_once 'classes/Dog.php';
    require_once 'includes/db_utils.php';

    $db = new Database();

    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header("Location: login.php");
        exit;
    }

    $shelters = $db->getAllShelters();

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_dog'])) {

        $imagePath = trim($_POST['image_path']) ?: 'images/default.jpg';

        $success = $db->addDog(
            intval($_POST['shelter_id']),
            trim($_POST['name']),
            trim($_POST['breed']),
            intval($_POST['age']),
            $_POST['gender'],
            $_POST['size'],
            isset($_POST['vaccinated']) ? 1 : 0,
            trim($_POST['description']),
            'available',
            $imagePath
        );

        if ($success) {
            header("Location: dashboard.php?tab=dogs&msg=added");
        }
        else {
            $error = "Greška pri upisu u bazu.";
        }
    }
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Dodaj psa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="register-page">
    <div class="register-container add-dog-page">
        <h2>Dodaj novog psa</h2>

        <?php if (isset($error)): ?>
            <div class="message error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Sklonište:</label>
            <select name="shelter_id" required>
                <?php foreach($shelters as $s): ?>
                    <option value="<?= $s->getId() ?>"><?= htmlspecialchars($s->getName()) ?></option>
                <?php endforeach; ?>
            </select>

            <label>Ime psa:</label>
            <input type="text" name="name" required placeholder="Ime psa">

            <label>Rasa:</label>
            <input type="text" name="breed" required placeholder="Rasa">

            <label>Godine:</label>
            <input type="number" name="age" min="0" value="0">

            <label>Pol:</label>
            <select name="gender">
                <option value="male">Muško (M)</option>
                <option value="female">Žensko (Ž)</option>
            </select>

            <label>Veličina:</label>
            <select name="size">
                <option value="small">Mali</option>
                <option value="medium">Srednji</option>
                <option value="large">Veliki</option>
            </select>

            <label><input type="checkbox" name="vaccinated" value="1"> Vakcinisan </label>

            <label>Opis:</label>
            <textarea name="description" rows="3" placeholder="Kratak opis..."></textarea>

            <label>Putanja slike:</label>
            <input type="text" name="image_path" placeholder="npr. images/mujpas.jpg">
            <p>Ostavi prazno za default sliku</p>

            <button type="submit" name="add_dog" class="btn">Sačuvaj psa</button>
            <a href="dashboard.php?tab=dogs" class="btn-back">Nazad</a>
        </form>
    </div>
</body>
</html>