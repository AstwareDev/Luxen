<?php 
    // includes
    include '../classes/User.php';

    // Declaring User
    $user = new User();

    $user->register($_POST);
?>