<?php
session_start();

require_once "../classes/User.php";

$user = new User();

$username = $_POST['username'];
$password = $_POST['password'];

$result = $user->login($username);

if($result->num_rows == 1){

    $row = $result->fetch_assoc();

    if(password_verify($password, $row['password'])){

        $_SESSION['id'] = $row['id'];
        $_SESSION['full_name'] = $row['first_name'] . " " . $row['last_name'];

        header("Location: ../views/dashboard.php");
        exit;

    }else{
        echo "Incorrect Password!";
    }

}else{
    echo "Username not found!";
}