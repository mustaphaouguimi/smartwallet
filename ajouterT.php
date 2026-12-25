<?php
require 'config/database.php';
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit;
}
$user_id=$_SESSION['user']['id'];



$erreurs=[];
if($_SERVER['REQUEST_METHOD']=="POST"){
    $amount=htmlspecialchars(($_POST['amount']));
    $description=htmlspecialchars($_POST['description']);
    $type=htmlspecialchars($_POST['type']);
    $categorie_id=$_POST['categorie_id'];
    if($amount==''){
       $erreurs[amount]='amount est obligatoire';
    }

    if($description==''){
        $erreurs['description']= 'description est obligatoire';
    }
    if(count($erreurs)==0){
        $stmt=$pdo->prepare("INSERT INTO transactions(amount, description,type,categorie_id,users_id) VALUES(?,?,?,?,?)");
        if($stmt->execute([$amount,$description,$type,$categorie_id,$user_id])){
            echo 'transactions added succeflly';
            header('Location: dashboard.php');
            exit;

        }else {
            echo 'error';
        }
    }
}