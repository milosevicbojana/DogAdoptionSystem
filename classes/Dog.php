<?php

class Dog 
{
    private $id;
    private $shelter_id;
    private $name;
    private $image;
    private $breed;
    private $age;
    private $gender;
    private $size;
    private $vaccinated;
    private $description;
    private $status;
    private $shelterName;

    public function __construct($id, $shelter_id, $name, $image, $breed, $age, $gender, $size, $vaccinated, $description, $status, $shelterName) {
        $this->id = $id;
        $this->shelter_id = $shelter_id;
        $this->name = $name;
        $this->image = $image;
        $this->breed = $breed;
        $this->age = $age;
        $this->gender = $gender;
        $this->size = $size;
        $this->vaccinated = $vaccinated;
        $this->description = $description;
        $this->status = $status;
        $this->shelterName = $shelterName;
    }

    public function getId() { return $this->id; }
    public function getShelterId() { return $this->shelter_id; }
    public function getName() { return $this->name; }
    public function getImage() { return $this->image; }
    public function getBreed() { return $this->breed; }
    public function getAge() { return $this->age; }
    public function getGender() { return $this->gender; }
    public function getSize() { return $this->size; }
    public function isVaccinated() { return $this->vaccinated; }
    public function getDescription() { return $this->description; }
    public function getStatus() { return $this->status; }
    public function getShelterName() { return $this->shelterName; }
}