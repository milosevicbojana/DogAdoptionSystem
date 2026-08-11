<?php 
session_start();
require_once 'classes/User.php';
require_once 'classes/Dog.php';
require_once 'classes/Shelter.php';
require_once 'classes/AdoptionRequest.php';
require_once 'includes/db_utils.php';
require_once 'includes/constants.php';

$db = new Database();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$users = $db->getAllUsers();
$shelters = $db->getAllShelters();
$dogs = $db->getAllDogs(); 
$requests = $db->getAllAdoptionRequests();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['change_role'])) {
        $uId = intval($_POST['user_id']);
        $newRole = $_POST['role'];
        if ($uId != $_SESSION['user_id']) {
            $db->updateUserRole($uId, $newRole);
            header("Location: dashboard.php?tab=users&msg=updated");
            exit;
        }
    }

    if (isset($_POST['delete_user'])) {
        $uId = intval($_POST['user_id']);
        if ($uId != $_SESSION['user_id']) {
            $db->deleteUser($uId);
            header("Location: dashboard.php?tab=users&msg=deleted");
            exit;
        }
    }

    if (isset($_POST['delete_dog'])) {
        $dogId = intval($_POST['dog_id']);
        if ($db->deleteDog($dogId)) {
            header("Location: dashboard.php?tab=dogs&msg=deleted");
            exit;
        }
    }

    if (isset($_POST['edit_dog'])) {
        $dogId = intval($_POST['dog_id']);
        $isVaccinated = isset($_POST['vaccinated']) ? 1 : 0;

        $data = [
            'name'        => $_POST['name'],
            'breed'       => $_POST['breed'],
            'age'         => intval($_POST['age']),
            'size'        => $_POST['size'],
            'vaccinated'  => $isVaccinated,
            'status'      => $_POST['status'],
            'description' => $_POST['description'],
            'shelter_id'  => intval($_POST['shelter_id'])
        ];

        $data['image'] = trim($_POST['image_path']) ?: $_POST['old_image'];

        if ($db->updateDog($dogId, $data)) {
            header("Location: dashboard.php?tab=dogs&msg=updated");
            exit;
        }
    }

    if (isset($_POST['request_id'])) {
        $requestId = intval($_POST['request_id']);
        if ($_POST['action'] === 'approve') {
            $db->approveRequest($requestId);
            header("Location: dashboard.php?tab=requests&msg=approved");
            exit;
        } elseif ($_POST['action'] === 'reject') {
            $db->rejectRequest($requestId);
            header("Location: dashboard.php?tab=requests&msg=rejected");
            exit;
        }
    }
}

$editDogId = isset($_GET['edit']) ? intval($_GET['edit']) : null;
$activeTab = $_GET['tab'] ?? 'users';
?>

<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
    <body>
        <h1>Admin Dashboard</h1>
        <p> Dobrodošli, <?= htmlspecialchars($_SESSION['username']) ?>! <a href="logout.php">Odjavi se</a></p>

        <div class="admin-tabs">
            <a href="dashboard.php?tab=users" class="tab-btn <?= $activeTab=='users'?'active':'' ?>">Korisnici</a>
            <a href="dashboard.php?tab=shelters" class="tab-btn <?= $activeTab=='shelters'?'active':'' ?>">Skloništa</a>
            <a href="dashboard.php?tab=dogs" class="tab-btn <?= $activeTab=='dogs'?'active':'' ?>">Psi</a>
            <a href="dashboard.php?tab=requests" class="tab-btn <?= $activeTab=='requests'?'active':'' ?>">Zahtevi</a>
        </div>

        <?php if($activeTab=='users'): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Korisničko ime</th>
                    <th>Email</th>
                    <th>Telefon</th>
                    <th>Uloga</th>
                    <th>Akcije</th>
                </tr>
                <?php foreach($users as $user): ?>
                <tr>
                    <td><?= $user->getId() ?></td>
                    <td><?= htmlspecialchars($user->getUsername()) ?></td>
                    <td><?= htmlspecialchars($user->getEmail()) ?></td>
                    <td><?= htmlspecialchars($user->getPhone()) ?></td>
                    <td>
                        <?php if ($user->getId() != $_SESSION['user_id']): ?>
                            <form method="POST">
                                <input type="hidden" name="user_id" value="<?= $user->getId() ?>">
                                <select name="role">
                                    <option value="user" <?= $user->getRole() === 'user' ? 'selected' : '' ?>>User</option>
                                    <option value="admin" <?= $user->getRole() === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <button type="submit" name="change_role" class="btn">Sačuvaj</button>
                            </form>
                        <?php else: ?>
                            <span><?= $user->getRole() ?> (Vi)</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($user->getId() != $_SESSION['user_id']): ?>
                            <form method="POST" onsubmit="return confirm('Obrisati?')">
                                <input type="hidden" name="user_id" value="<?= $user->getId() ?>">
                                <button type="submit" name="delete_user" class="btn btn-delete">Obrisi</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>

        <?php elseif($activeTab=='shelters'): ?>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Naziv</th>
                    <th>Adresa</th>
                    <th>Grad</th>
                    <th>Telefon</th>
                </tr>
                <?php foreach($shelters as $shelter): ?>
                <tr>
                    <td><?= $shelter->getId() ?></td>
                    <td><?= htmlspecialchars($shelter->getName()) ?></td>
                    <td><?= htmlspecialchars($shelter->getAddress()) ?></td>
                    <td><?= htmlspecialchars($shelter->getCity()) ?></td>
                    <td><?= htmlspecialchars($shelter->getPhone()) ?></td>
                </tr>
                <?php endforeach; ?>
            </table>

        <?php elseif($activeTab=='dogs'): ?>
    <?php $editDogId = isset($_GET['edit']) ? intval($_GET['edit']) : 0; ?>
    <table>
        <tr>
            <th>Slika</th>
            <th>Ime</th>
            <th>Rasa</th>
            <th>Godine</th>
            <th>Pol</th>
            <th>Vakcinisan</th>
            <th>Status</th>
            <th>Sklonište</th>
            <th>Akcije</th>
        </tr>
        <?php foreach($dogs as $dog): ?>
        <tr>
            <?php if ($editDogId == $dog->getId()): ?>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="dog_id" value="<?= $dog->getId() ?>">
                <input type="hidden" name="old_image" value="<?= htmlspecialchars($dog->getImage()) ?>">
                <input type="hidden" name="size" value="<?= $dog->getSize() ?>">
                <input type="hidden" name="description" value="<?= $dog->getDescription() ?>">
                <input type="hidden" name="status" value="<?= $dog->getStatus() ?>">

                <td>
                    <?php 
                        $imgSrc = htmlspecialchars($dog->getImage()) ?: 'images/default-dog.jpg'; 
                    ?>
                    <img src="<?= $imgSrc ?>" class="dog-thumb">
                    <input type="text" name="image_path" value="<?= htmlspecialchars($dog->getImage()) ?>" placeholder="npr. images/mujpas.jpg">
                </td>
                <td><input type="text" name="name" class="input-text" value="<?= htmlspecialchars($dog->getName()) ?>" required></td>
                <td><input type="text" name="breed" class="input-text" value="<?= htmlspecialchars($dog->getBreed()) ?>"></td>
                <td><input type="number" name="age" class="input-number" value="<?= $dog->getAge() ?>"></td>
                <td><?= $dog->getGender() == 'male' ? 'M' : 'Ž' ?></td>
                <td><input type="checkbox" name="vaccinated" value="1" <?= $dog->isVaccinated() ? 'checked' : '' ?>></td>
                <td><span class="badge-<?= $dog->getStatus() ?>"><?= ucfirst($dog->getStatus()) ?></span></td>
                <td>
                    <select name="shelter_id" class="input-select">
                        <?php foreach($shelters as $s): ?>
                            <option value="<?= $s->getId() ?>" <?= $s->getId() == $dog->getShelterId() ? 'selected' : '' ?>>
                                <?= htmlspecialchars($s->getName()) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>
                    <button type="submit" name="edit_dog" class="btn">Sačuvaj</button>
                    <a href="dashboard.php?tab=dogs" class="btn">Odustani</a>
                </td>
            </form>
            <?php else: ?>
                <td>
                    <?php $imgSrc = htmlspecialchars($dog->getImage()) ?: 'images/default-dog.jpg'; ?>
                    <img src="<?= $imgSrc ?>" class="dog-thumb">
                </td>
                <td><strong><?= htmlspecialchars($dog->getName()) ?></strong></td>
                <td><?= htmlspecialchars($dog->getBreed()) ?></td>
                <td><?= $dog->getAge() ?> god.</td>
                <td><?= $dog->getGender() == 'male' ? 'M' : 'Ž' ?></td>
                <td><?= $dog->isVaccinated() ? 'Da' : 'Ne' ?></td>
                <td><span class="badge-<?= $dog->getStatus() ?>"><?= ucfirst($dog->getStatus()) ?></span></td>
                <td><?= htmlspecialchars($dog->getShelterName()) ?></td>
                <td>
                    <a href="dashboard.php?tab=dogs&edit=<?= $dog->getId() ?>" class="btn">Edit</a>
                    <form method="POST" style="display:inline;" onsubmit="return confirm('Sigurno?')">
                        <input type="hidden" name="dog_id" value="<?= $dog->getId() ?>">
                        <button type="submit" name="delete_dog" class="btn btn-delete">Obriši</button>
                    </form>
                </td>
            <?php endif; ?>
        </tr>
        <?php endforeach; ?>
    </table>
    <a href="add_dog.php" class="btn-add-dog">+ Dodaj novog psa</a>

        <?php elseif($activeTab=='requests'): ?>
            <table>
                <tr>
                    <th>Korisnik</th>
                    <th>Pas</th>
                    <th>Datum</th>
                    <th>Status</th>
                    <th>Akcije</th>
                </tr>
                <?php foreach($requests as $req): ?>
                <tr>
                    <td><?= htmlspecialchars($req->getUsername()) ?></td>
                    <td><?= htmlspecialchars($req->getDogName()) ?></td>
                    <td><?= $req->getRequestDate() ?></td>
                    <td><?= $req->getStatus() ?></td>
                    <td>
                        <?php if($req->getStatus() === 'pending'): ?>
                            <form method="POST">
                                <input type="hidden" name="request_id" value="<?= $req->getId() ?>">
                                <button name="action" value="approve" class="btn btn-approve">Odobri</button>
                                <button name="action" value="reject" class="btn btn-delete">Odbij</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </body>
</html>