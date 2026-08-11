<?php
require_once ("constants.php");

class Database
{
    private $conn;
    // Šta je zapravo $conn?
    // $conn je PDO objekat, odnosno konekcija ka bazi podataka.
    // Konkretno:
    // private ?PDO $conn = null;
    // znači da $conn čuva objekat tipa PDO (PHP Data Objects) koji predstavlja vezu sa MySQL bazom.
    // Čemu služi $conn?
    // Služi da preko njega:
    // šalješ SQL upite
    // čitaš podatke iz baze
    // ubacuješ podatke
    // brišeš podatke
    // ažuriraš podatke
    // Bez $conn — nema komunikacije sa bazom.

    public function __construct($configFile = __DIR__ . "/../config.ini")
    {
        if ($config = parse_ini_file($configFile)) {
            $host = $config["host"];
            $database = $config["database"];
            $user = $config["user"];
            $password = $config["password"];

            try {
                $this->conn = new PDO(
                    "mysql:host=$host;dbname=$database;charset=utf8",
                    $user,
                    $password
                );
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Greška pri konekciji: " . $e->getMessage());
            }
        }
    }

    public function __destruct()
    {
        $this->conn = null;
    }

    public function insertUser(User $user) 
    {
        try {
            $sql = "INSERT INTO users (username, email, password, phone, role) 
                    VALUES (:username, :email, :password, :phone, :role)";
            
            $st = $this->conn->prepare($sql);
            $st->bindValue(":username", $user->getUsername(), PDO::PARAM_STR);
            $st->bindValue(":email", $user->getEmail(), PDO::PARAM_STR);
            $hashedPassword = password_hash($user->getPassword(), PASSWORD_DEFAULT);
            $st->bindValue(":password", $hashedPassword, PDO::PARAM_STR);
            $st->bindValue(":phone", $user->getPhone(), PDO::PARAM_STR);
            $st->bindValue(":role", $user->getRole(), PDO::PARAM_STR);
            
            return $st->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function checkLogin($username, $password)
    {
        $sql = "SELECT * FROM " . TBL_USERS . " WHERE " . COL_USER_USERNAME . " = :username";
        $st = $this->conn->prepare($sql);
        $st->execute([":username" => $username]);
        $data = $st->fetch(PDO::FETCH_ASSOC);
        if ($data && password_verify($password, $data[COL_USER_PASSWORD])) {
            return new User(
                $data[COL_USER_ID],
                $data[COL_USER_USERNAME],
                $data[COL_USER_EMAIL],
                $data[COL_USER_PASSWORD],
                $data[COL_USER_PHONE],
                $data[COL_USER_ROLE]
            );
        }
        return false;
    }

    public function getUserById($userId)
    {
        $sql = "SELECT * FROM " . TBL_USERS . " WHERE " . COL_USER_ID . " = :id";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $userId]);
        $data = $st->fetch(PDO::FETCH_ASSOC); //obican fetch jer vraca jedan red
        if($data){
            return new User(
                $data[COL_USER_ID],
                $data[COL_USER_USERNAME],
                $data[COL_USER_EMAIL],
                $data[COL_USER_PASSWORD],
                $data[COL_USER_PHONE],
                $data[COL_USER_ROLE]
            );
        }
        return null;
    }

    public function getAllUsers()
    {
        $sql = "SELECT * FROM " . TBL_USERS . " ORDER BY " . COL_USER_ID;
        $result = $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC); //query kada nema parametre da pipera, fetchAll kada vraca niz
        $users = [];
        foreach ($result as $data){
            $users[] = new User($data[COL_USER_ID],
                $data[COL_USER_USERNAME],
                $data[COL_USER_EMAIL],
                $data[COL_USER_PASSWORD],
                $data[COL_USER_PHONE],
                $data[COL_USER_ROLE]
            );
        }
        return $users;
    }

    public function deleteUser($userId)
    {
        $sql = "DELETE FROM " . TBL_USERS . " WHERE " . COL_USER_ID . " = :id";
        return $this->conn->prepare($sql)->execute([":id" => $userId]); //prepare jer ima param :id
    }

    public function updateUserRole($userId, $role)
    {
        $sql = "UPDATE " . TBL_USERS . "
                SET " . COL_USER_ROLE . " = :role
                WHERE " . COL_USER_ID . " = :id";

        return $this->conn->prepare($sql)->execute([
            ":role" => $role,
            ":id" => $userId
        ]);
    }

    public function getAllShelters()
    {
        $sql = "SELECT * FROM " . TBL_SHELTERS . " ORDER BY " . COL_SHELTER_ID;
        $result = $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        $shelters = [];
        foreach ($result as $data){
            $shelters[] = new Shelter(
                $data[COL_SHELTER_ID],
                $data[COL_SHELTER_NAME],
                $data[COL_SHELTER_ADDRESS],
                $data[COL_SHELTER_CITY],
                $data[COL_SHELTER_PHONE],
                $data[COL_SHELTER_EMAIL]
            );
        }
        return $shelters;
    }

    public function getAllDogs()
    {
        $sql = "SELECT d.*, s." . COL_SHELTER_NAME . " AS shelter_name
                FROM " . TBL_DOGS . " d
                JOIN " . TBL_SHELTERS . " s 
                ON d." . COL_DOG_SHELTER_ID . " = s." . COL_SHELTER_ID . "
                WHERE d." . COL_DOG_STATUS . " = 'available'";  

        $st = $this->conn->query($sql);
        $results = $st->fetchAll(PDO::FETCH_ASSOC);
        $dogs = [];
        foreach ($results as $data) {
            $dogs[] = new Dog(
                $data[COL_DOG_ID],
                $data[COL_DOG_SHELTER_ID],
                $data[COL_DOG_NAME],
                $data[COL_DOG_IMAGE],
                $data[COL_DOG_BREED],
                $data[COL_DOG_AGE],
                $data[COL_DOG_GENDER],
                $data[COL_DOG_SIZE],
                $data[COL_DOG_VACCINATED],
                $data[COL_DOG_DESCRIPTION],
                $data[COL_DOG_STATUS],
                $data['shelter_name']
            );
        }
        return $dogs;
    }

    public function getDogs($breed = '', $gender = '', $status = '')
    {
        $sql = "SELECT d.*, s." . COL_SHELTER_NAME . " AS shelter_name 
                FROM " . TBL_DOGS . " d
                JOIN " . TBL_SHELTERS . " s ON d." . COL_DOG_SHELTER_ID . " = s." . COL_SHELTER_ID . "
                WHERE 1=1";
        
        $params = [];
        if ($breed) {
            $sql .= " AND d." . COL_DOG_BREED . " = :breed";
            $params[':breed'] = $breed;
        }
        if ($gender) {
            $sql .= " AND d." . COL_DOG_GENDER . " = :gender";
            $params[':gender'] = $gender;
        }
        if ($status) {
            $sql .= " AND d." . COL_DOG_STATUS . " = :status";
            $params[':status'] = $status;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $dogs = [];
        foreach ($results as $data) {
            $dogs[] = new Dog(
                $data[COL_DOG_ID],
                $data[COL_DOG_SHELTER_ID],
                $data[COL_DOG_NAME],
                $data[COL_DOG_IMAGE],
                $data[COL_DOG_BREED],
                $data[COL_DOG_AGE],
                $data[COL_DOG_GENDER],
                $data[COL_DOG_SIZE],
                $data[COL_DOG_VACCINATED],
                $data[COL_DOG_DESCRIPTION],
                $data[COL_DOG_STATUS],
                $data['shelter_name']
            );
        }
        return $dogs;
    }

    public function getDogById($dogId)
    {
        $sql = "SELECT d.*, s." . COL_SHELTER_NAME . " AS shelter_name
                FROM " . TBL_DOGS . " d
                JOIN " . TBL_SHELTERS . " s ON d." . COL_DOG_SHELTER_ID . " = s." . COL_SHELTER_ID . "
                WHERE d." . COL_DOG_ID . " = :id";
                
        $st = $this->conn->prepare($sql); //Koristiš prepare() jer: $dogId dolazi spolja (URL, forma) moraš da sprečiš SQL injection
        $st->execute([":id" => $dogId]);
        $data = $st->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return new Dog(
                $data[COL_DOG_ID],
                $data[COL_DOG_SHELTER_ID],
                $data[COL_DOG_NAME],
                $data[COL_DOG_IMAGE],
                $data[COL_DOG_BREED],
                $data[COL_DOG_AGE],
                $data[COL_DOG_GENDER],
                $data[COL_DOG_SIZE],
                $data[COL_DOG_VACCINATED],
                $data[COL_DOG_DESCRIPTION],
                $data[COL_DOG_STATUS],
                $data['shelter_name']
            );
        }
        return null;
    }

    public function addDog($shelter_id, $name, $breed, $age, $gender, $size, $vaccinated, $description, $status = 'available', $image = null)
    {
        $sql = "INSERT INTO " . TBL_DOGS . " 
                (" . COL_DOG_SHELTER_ID . ", " . COL_DOG_NAME . ", " . COL_DOG_IMAGE . ", " . COL_DOG_BREED . ", " . COL_DOG_AGE . ", " . COL_DOG_GENDER . ", " . COL_DOG_SIZE . ", " . COL_DOG_VACCINATED . ", " . COL_DOG_DESCRIPTION . ", " . COL_DOG_STATUS . ")
                VALUES 
                (:shelter_id, :name, :image, :breed, :age, :gender, :size, :vaccinated, :description, :status)";

        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':shelter_id' => $shelter_id,
            ':name' => $name,
            ':image' => $image,
            ':breed' => $breed,
            ':age' => $age,
            ':gender' => $gender,
            ':size' => $size,
            ':vaccinated' => $vaccinated,
            ':description' => $description,
            ':status' => $status
        ]);
    }

    public function deleteDog($dogId)
    {
        $sql = "DELETE FROM " . TBL_DOGS . " WHERE " . COL_DOG_ID . " = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $dogId]);
    }

    public function updateDog($dogId, $data)
    {
        $sql = "UPDATE dogs SET 
                name = :name, 
                breed = :breed, 
                age = :age, 
                size = :size, 
                vaccinated = :vaccinated, 
                status = :status, 
                description = :description, 
                shelter_id = :shelter_id"; 
        
        if (isset($data['image'])) {
            $sql .= ", image = :image";
        }
        $sql .= " WHERE dog_id = :id"; 
        $stmt = $this->conn->prepare($sql);
        $params = [
            ':name'         => $data['name'],
            ':breed'        => $data['breed'],
            ':age'          => $data['age'],
            ':size'         => $data['size'],
            ':vaccinated'   => $data['vaccinated'],
            ':status'       => $data['status'],
            ':description'  => $data['description'],
            ':shelter_id'   => $data['shelter_id'],
            ':id'           => $dogId
        ];

        if (isset($data['image'])) {
            $params[':image'] = $data['image'];
        }

        return $stmt->execute($params);
    }

    public function getAllBreeds()
    {
        $sql = "SELECT DISTINCT " . COL_DOG_BREED . " FROM " . TBL_DOGS . " 
                WHERE " . COL_DOG_BREED . " IS NOT NULL AND " . COL_DOG_BREED . " != '' 
                ORDER BY " . COL_DOG_BREED . " ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function createAdoptionRequest($userId, $dogId, $message)
    {
        $sql = "INSERT INTO " . TBL_REQUESTS . "
                (" . COL_REQUEST_USER_ID . ", " . COL_REQUEST_DOG_ID . ", " . COL_REQUEST_STATUS . ", " . COL_REQUEST_MESSAGE . ")
                VALUES (:uid, :did, 'pending', :msg)";
        return $this->conn->prepare($sql)->execute([
            ":uid" => $userId,
            ":did" => $dogId,
            ":msg" => $message
        ]);
    }

    public function userHasPendingRequest($userId, $dogId)
    {
        $sql = "SELECT * FROM " . TBL_REQUESTS . "
                WHERE " . COL_REQUEST_USER_ID . " = :uid
                AND " . COL_REQUEST_DOG_ID . " = :did
                AND " . COL_REQUEST_STATUS . " = 'pending'";
        $st = $this->conn->prepare($sql);
        $st->execute([":uid" => $userId, ":did" => $dogId]);
        return $st->fetch() ? true : false;
    }

    public function getRequestsByUser($userId)
    {
        $sql = "SELECT ar.*, d." . COL_DOG_NAME . " AS dog_name
                FROM " . TBL_REQUESTS . " ar
                JOIN " . TBL_DOGS . " d ON ar." . COL_REQUEST_DOG_ID . " = d." . COL_DOG_ID . "
                WHERE ar." . COL_REQUEST_USER_ID . " = :uid
                ORDER BY ar." . COL_REQUEST_ID . " DESC";
                
        $st = $this->conn->prepare($sql);
        $st->execute([":uid" => $userId]);
        $results = $st->fetchAll(PDO::FETCH_ASSOC);
        $requests = [];
        foreach ($results as $data) {
            $requests[] = new AdoptionRequest(
                $data[COL_REQUEST_ID],
                $data[COL_REQUEST_USER_ID],
                $data[COL_REQUEST_DOG_ID],
                $data[COL_REQUEST_MESSAGE],
                $data[COL_REQUEST_STATUS],
                $data[COL_REQUEST_DATE],
                null,         
                $data['dog_name']
            );
        }
        return $requests;
    }

    public function cancelRequest($requestId, $userId)
    {
        $sql = "DELETE FROM " . TBL_REQUESTS . "
                WHERE " . COL_REQUEST_ID . " = :id
                AND " . COL_REQUEST_USER_ID . " = :uid
                AND " . COL_REQUEST_STATUS . " = 'pending'";
        return $this->conn->prepare($sql)->execute([
            ":id" => $requestId,
            ":uid" => $userId
        ]);
    }

    public function approveRequest($requestId)
    {
        $sql = "SELECT " . COL_REQUEST_DOG_ID . "
                FROM " . TBL_REQUESTS . "
                WHERE " . COL_REQUEST_ID . " = :id";
        $st = $this->conn->prepare($sql);
        $st->execute([":id" => $requestId]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if (!$row) return false;
        $dogId = $row[COL_REQUEST_DOG_ID];

        $this->conn->prepare( //request postaje apptoved
            "UPDATE " . TBL_REQUESTS . "
             SET " . COL_REQUEST_STATUS . " = 'approved'
             WHERE " . COL_REQUEST_ID . " = :id"
        )->execute([":id" => $requestId]);

        $this->conn->prepare( //pas postaje adopred
            "UPDATE " . TBL_DOGS . "
             SET " . COL_DOG_STATUS . " = 'adopted'
             WHERE " . COL_DOG_ID . " = :did"
        )->execute([":did" => $dogId]);

        $this->conn->prepare( //svi ostali zahtevi rejected
            "UPDATE " . TBL_REQUESTS . "
             SET " . COL_REQUEST_STATUS . " = 'rejected'
             WHERE " . COL_REQUEST_DOG_ID . " = :did
             AND " . COL_REQUEST_ID . " != :id"
        )->execute([":did" => $dogId, ":id" => $requestId]);

        return true;
    }

    public function getAllAdoptionRequests()
    {
        $sql = "SELECT ar.*, u." . COL_USER_USERNAME . " AS username,
                        d." . COL_DOG_NAME . " AS dog_name
                FROM " . TBL_REQUESTS . " ar
                JOIN " . TBL_USERS . " u ON ar." . COL_REQUEST_USER_ID . " = u." . COL_USER_ID . "
                JOIN " . TBL_DOGS . " d ON ar." . COL_REQUEST_DOG_ID . " = d." . COL_DOG_ID . "
                ORDER BY FIELD(ar." . COL_REQUEST_STATUS . ", 'pending', 'approved', 'rejected'),
                        ar." . COL_REQUEST_ID . " DESC";

        $st = $this->conn->query($sql);
        $results = $st->fetchAll(PDO::FETCH_ASSOC);
        $requests = [];
        foreach ($results as $data) {
            $requests[] = new AdoptionRequest(
                $data[COL_REQUEST_ID],
                $data[COL_REQUEST_USER_ID],
                $data[COL_REQUEST_DOG_ID],
                $data[COL_REQUEST_MESSAGE],
                $data[COL_REQUEST_STATUS],
                $data[COL_REQUEST_DATE],
                $data['username'],
                $data['dog_name']
            );
        }
        return $requests;
    }

    public function rejectRequest($requestId)
    {
        $sql = "UPDATE " . TBL_REQUESTS . "
                SET " . COL_REQUEST_STATUS . " = 'rejected'
                WHERE " . COL_REQUEST_ID . " = :id";

        return $this->conn->prepare($sql)->execute([":id" => $requestId]);
    }
}