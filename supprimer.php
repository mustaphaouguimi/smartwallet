<?php
require 'config/database.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $stmt=$pdo->prepare('DELETE FROM transactions WHERE id=:id');
    if
    ($stmt->execute([':id'=>$_POST['id']])){
    header('Location: dashboard.php');
exit;}
}

