<?php

class Shelter 
{
    private $id;
    private $name;
    private $address;
    private $city;
    private $phone;
    private $email;

    public function __construct($id, $name, $address, $city, $phone, $email) {
        $this->id = $id;
        $this->name = $name;
        $this->address = $address;
        $this->city = $city;
        $this->phone = $phone;
        $this->email = $email;
    }

    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getAddress() { return $this->address; }
    public function getCity() { return $this->city; }
    public function getPhone() { return $this->phone; }
    public function getEmail() { return $this->email; }
}