<?php
require 'config/database.php';
$erreurs=[];
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit;

}
$user_id=$_SESSION['user']['id'];

if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=htmlspecialchars(trim($_POST['nom']));
    $description=htmlspecialchars(trim($_POST['description']));
    if($name==''){
        $erreurs['name']='le nom est obligatoire';
    }
    if($description==''){
        $erreurs['description']='description est obligatoire';
    }

    if(count($erreurs)==0){
        try {

        $stmt=$pdo->prepare('INSERT INTO categories (name,description,users_id) VALUES(?,?,?)');
        if($stmt->execute([$name,$description,$user_id])){
            
            session_start();
            $_SESSION['user']=$user;
            header('Location: /dashboard.php');
            exit;
        }
        } catch (PDOException $e){
            if($e->getCode()=='23000'){
                $erreurs['name']='this name already exist';
                echo $erreurs['name'];
            }else {throw $e;}
        }
    }

}