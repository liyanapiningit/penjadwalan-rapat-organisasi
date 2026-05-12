<?php

class User {

    protected $conn;

    private $username;
    private $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function setUsername($username) {
        $this->username = $username;
    }

    public function setPassword($password) {
        $this->password = $password;
    }

    public function login() {

        $username = $this->username;
        $password = md5($this->password);

        $query = "SELECT * FROM users
                  WHERE username='$username'
                  AND password='$password'";

        return $this->conn->query($query);
    }
}
?>