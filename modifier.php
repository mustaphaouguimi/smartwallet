<?php
require 'config/database.php';
session_start();
    if(!isset($_SESSION['user'])){
        header('Location: login.php');
        exit;
    }
    $transaction=$_SESSION['transaction'];
    $user_id=$_SESSION['user']['id'];
$categories=$pdo->query("SELECT * FROM categories WHERE users_id=$user_id ")->fetchAll();
var_dump($_GET);
if($_SERVER['REQUEST_METHOD']=='GET'){
    if(isset($_GET['id'])){
$stmt=$pdo->prepare('SELECT * FROM transactions WHERE id= :id');
$stmt->execute([':id'=>$_GET['id']]);
$transaction=$stmt->fetch();

$_SESSION['transaction']=$transaction;
// var_dump($transaction);
}
}
$erreurs='';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $amount=htmlspecialchars($_POST['amount']);
    $description=htmlspecialchars($_POST['description']);
    $categorie=htmlspecialchars($_POST['categorie_id']);
    $type=htmlspecialchars($_POST['type']);
    $transaction_date=htmlspecialchars($_POST['transaction_date']);
    $id=$_SESSION['transaction']['id'];
    if(empty($amount) || empty($description)){
         $erreurs='amount et description sont obligatoire';
    }
   

    $stmt=$pdo->prepare('UPDATE transactions SET amount=:amount , description=:description, type=:type,transaction_date=:transaction_date,categorie_id=:categorie_id WHERE id=:id');
    if($stmt->execute([
        'amount'=>''.$amount,
        'description'=>$description,
        'type'=>$type,
        'categorie_id'=>$categorie,
        'transaction_date'=>$transaction_date,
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
    <form  method='POST' action="modifier.php?id=<?transaction['id']?>">
        
        <button type="submit">modifier transaction</button>
        <input type="hidden" name='id' value='<?=$transaction['id']?>'>
        
        <input type="number" name="amount" value="<?= $transaction['amount'] ?>">
        <input type="text" name='description' value="<?=$transaction['description'] ?>" placeholder="description">
        <select name="categorie_id" id="categorie_id">
            <?php foreach($categories as $categorie):?>
            <option value="<?=$categorie['id']?>"><?=$categorie['name']?></option>
                    <?php endforeach;?>
        </select>
        <select name="type" id="type">
            <option value="income">Income</option>
            <option value="expense">Expense</option>
        </select>
        <input type="date" name='transaction_date' value="<?= date('Y-m-d', strtotime($transaction['transaction_date'])) ?>"

 placeholder='date de transaction'>
    </form>
    
</body>
</html>