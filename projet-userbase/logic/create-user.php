<?php

    require "../models/User.php";
    require "../managers/UserManager.php";
    
    $newManager = new UserManager();
    
    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $role = $_POST["role"];
    
    $newUser = new User($username, $email, $password, $role);
    
    $newManager -> saveUser($newUser);
?>
