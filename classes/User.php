<?php

class User 
{
    private $id;
    private $username;
    private $email;
    private $password;
    private $phone;
    private $role;

    public function __construct($id, $username, $email, $password, $phone, $role){
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password = $password;
        $this->phone = $phone;
        $this->role = $role;
    }

    public function getId() { return $this->id;}
    public function getUsername(){ return $this->username; }
    public function getEmail() { return $this->email; }
    public function getPassword() { return $this->password; }
    public function getPhone() { return $this->phone; }
    public function getRole() { return $this->role; }
}