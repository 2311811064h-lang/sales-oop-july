<?php

require_once "Database.php";

class User extends Database
{
    public function register($first_name, $last_name, $username, $password)
    {
        $password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(first_name, last_name, username, password)
                VALUES('$first_name', '$last_name', '$username', '$password')";

        return $this->connect()->query($sql);
    }

    public function login($username)
{
    $sql = "SELECT * FROM users
            WHERE username = '$username'";

    return $this->connect()->query($sql);
}
}