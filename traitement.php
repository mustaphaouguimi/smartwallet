<?php
require 'config/database.php';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $name=htmlspecialchars($_POST['name']) ;
    $email=htmlspecialchars($_POST['email']) ;
    $password=htmlspecialchars($_POST['password']) ;
    $hashedPassword=password_hash($password,PASSWORD_BCRYPT);
    $checkEmai=$pdo->prepare('SELECT email FROM users WHERE email=?');
    $checkEmai->execute([$email]);
    if($checkEmai->fetchColumn()>0){
        echo 'Email already exists';
    }else{
        $stmt=$pdo->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)");
        if($stmt->execute([$name,$email,$hashedPassword])){
            echo "acount created successfully";
            header("Location: /dashboard.php");
        }else{
            echo "error";
        }
    }
}

?>