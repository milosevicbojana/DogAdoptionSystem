<?php

class AdoptionRequest 
{
    private $id;
    private $user_id;
    private $dog_id;
    private $message;
    private $status;
    private $request_date;
    private $username;     
    private $dogName;      

    public function __construct($id, $user_id, $dog_id, $message, $status, $request_date = null, $username = null, $dogName = null) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->dog_id = $dog_id;
        $this->message = $message;
        $this->status = $status;
        $this->request_date = $request_date;
        $this->username = $username;
        $this->dogName = $dogName;
    }

    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getDogId() { return $this->dog_id; }
    public function getMessage() { return $this->message; }
    public function getStatus() { return $this->status; }
    public function getRequestDate() { return $this->request_date; }
    public function getUsername() { return $this->username; }
    public function getDogName() { return $this->dogName; }
}