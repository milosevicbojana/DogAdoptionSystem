<?php
session_start();
require_once 'classes/AdoptionRequest.php';
require_once 'includes/db_utils.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$db = new Database();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_id'])) {
    $requestId = intval($_POST['request_id']);
    $db->cancelRequest($requestId, $_SESSION['user_id']);
    header("Location: requests.php");
    exit;
}

$requests = $db->getRequestsByUser($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Moji zahtevi</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>
    <br>
    <table border="1">
        <tr>
            <th>Pas</th>
            <th>Datum</th>
            <th>Status</th>
            <th>Poruka</th>
            <th>Akcija</th>
        </tr>

        <?php foreach($requests as $req): ?>
        <tr>
            <td><?= htmlspecialchars($req->getDogName()) ?></td>
            <td><?= $req->getRequestDate() ?></td>
            <td>
                <span><?= ucfirst($req->getStatus()) ?></span>
            </td>
            <td><?= htmlspecialchars($req->getMessage()) ?></td>
            <td>
                <?php if($req->getStatus() === 'pending'): ?>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Sigurno želite da otkažete zahtev?')">
                        <input type="hidden" name="request_id" value="<?= $req->getId() ?>">
                        <button type="submit" class="btn btn-delete">Otkaži</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>