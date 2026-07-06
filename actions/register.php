<?php

require_once "../classes/User.php";

$user = new User();

$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$username = $_POST['username'];
$password = $_POST['password'];

$user->register($first_name, $last_name, $username, $password);

header("Location: ../views/index.php");
exit;