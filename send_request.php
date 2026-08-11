<?php
session_start();
require_once 'classes/AdoptionRequest.php';
require_once 'includes/db_utils.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $db = new Database();

    $user_id = $_SESSION['user_id'];
    $dog_id = intval($_POST['dog_id']);
    $message = trim($_POST['message']);

    if ($db->userHasPendingRequest($user_id, $dog_id)) {
        header("Location: index.php?error=vec_poslato");
        exit;
    }

    $noviZahtev = new AdoptionRequest(null, $user_id, $dog_id, $message, 'pending');

    $db->createAdoptionRequest( $noviZahtev->getUserId(), $noviZahtev->getDogId(), $noviZahtev->getMessage());

    header("Location: requests.php?success=1");
    exit;
}