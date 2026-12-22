<?php
require 'config/database.php';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $checkEmail=$pdo->prepare('SELECT * FROM users WHERE email=?');
    $checkEmail->execute([$email]);
    $user=$checkEmail->fetch(PDO::FETCH_ASSOC);
    
    if($user && password_verify($password,$user['password'])){
        echo 'welcome back';
        header('Location: dashboard.php');
        exit;
    }else{
        echo 'Email or password incorrect';
    }


}