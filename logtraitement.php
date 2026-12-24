<?php
require 'config/database.php';
if(isset($_GET['logout']) && $_GET['logout']==1){
    session_destroy();
    header('Location: login.php');
    exit;
}
if(isset($_GET['logout']) && $_GET['logout']==2){
    header('Location: index.php');
    exit;
}
if($_SERVER['REQUEST_METHOD']=="POST"){
    $email=htmlspecialchars($_POST['email']);
    $password=htmlspecialchars($_POST['password']);
    $checkEmail=$pdo->prepare('SELECT * FROM users WHERE email=?');
    $checkEmail->execute([$email]);
    $user=$checkEmail->fetch(PDO::FETCH_ASSOC);
    
    if($user && password_verify($password,$user['password'])){
        session_start();
        $_SESSION['user']= $user;
        echo 'welcome back';
        header('Location: dashboard.php');
        exit;
    } else{
        echo 'Email or password incorrect';
    }

}