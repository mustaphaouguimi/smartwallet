<?php
require 'config/database.php';
session_start();
    if(!isset($_SESSION['user'])){
        header('Location: login.php');
        exit;
    }
$user_id=$_SESSION['user']['id'];
$categories=$pdo->query("SELECT * FROM categories WHERE users_id=$user_id ")->fetchAll();
var_dump($_GET);
if($_SERVER['REQUEST_METHOD']=='GET'){
    if(isset($_GET['id'])){
$stmt=$pdo->prepare('SELECT * FROM categories WHERE id= :id');
$stmt->execute([':id'=>$_GET['id']]);
$categories=$stmt->fetch();

$_SESSION['categories']=$categories;
 var_dump($categories['id']);
}
}

$erreurs='';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name=htmlspecialchars($_POST['name']);
    $description=htmlspecialchars($_POST['description']);
    
    $id=$_POST['id'];
    if(empty($name) || empty($description)){
         $erreurs='name et description sont obligatoire';
    }
   

    $stmt=$pdo->prepare('UPDATE categories SET name=:name , description=:description WHERE id=:id');
    if($stmt->execute([
        'name'=>''.$name,
        'description'=>$description,
        
        'id'=>$id
    ])){
        header('Location: dashboard.php');
        exit;
    }
        


}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form  method='POST' action="modifiercategorie.php?id=<?=$categories['id']?>">
        
        <button type="submit">modifier categorie</button>
        <input type="hidden" name='id' value='<?=$categories['id']?>'>
        
        <input type="text" name="name" value="<?= $categories['name'] ?>">
        <input type="text" name='description' value="<?=$categories['description'] ?>" placeholder="description">

    </form>
    
</body>
</html>