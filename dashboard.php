<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method='POST'  action="dashtraitement.php">
    <button type="submit">ajouter catégorie</button>
     <input type="text" id="nom" name='nom' placeholder='nom de categorie'>
     <input type="text" id='description' name='description' placeholder='description'>
    </form>
    <a href="logtraitement.php?logout=1">Logout</a>
    <?php
    require 'config/database.php';
    session_start();
    if(!isset($_SESSION['user'])){
        header('Location: login.php');
        exit;
    }
     $user_id=$_SESSION['user']['id'];

    
    $transactions=$pdo->query("SELECT * FROM transactions WHERE users_id=$user_id  ORDER BY transactions.transaction_date")->fetchAll();
        $depenses=$pdo->query("SELECT * FROM transactions WHERE users_id=$user_id AND `type`='expense' ORDER BY transactions.transaction_date")->fetchAll();

    $mois=$pdo->query("SELECT DISTINCT MONTH(transaction_date) AS number ,MONTHNAME(transaction_date) AS name_months 
     FROM transactions ORDER BY number")->fetchAll();
    if($_SERVER['REQUEST_METHOD']=='POST'){
        if(isset($_POST['categorie_id'])){
        $categorie_id=$_POST['categorie_id'];
        if($categorie_id==''){
         $transactions=$pdo->query("SELECT * FROM transactions WHERE users_id=$user_id  ORDER BY transactions.transaction_date")->fetchAll();

        } else{
        $transactions=$pdo->query("SELECT * FROM transactions WHERE users_id=$user_id AND categorie_id=$categorie_id ORDER BY transactions.transaction_date")->fetchAll();
          }
    }
    
    elseif(isset($_POST['mois'])){
       $month=$_POST['mois'];
       if($month==''){
        $transactions=$pdo->query("SELECT * FROM transactions WHERE users_id=$user_id  ORDER BY transactions.transaction_date")->fetchAll();

       }else{
        $transactions=$pdo->query("SELECT * FROM transactions WHERE MONTH(transaction_date)=$month  AND  users_id=$user_id ORDER BY transaction_date")->fetchAll();

       }
    }elseif(isset($_POST['montant'])){
        $montant=$_POST['montant'];
        if($montant=="decroissant"){
        $transactions=$pdo->query("SELECT * FROM transactions WHERE users_id=$user_id  ORDER BY amount DESC")->fetchAll();

        }elseif($montant==='croissant'){
        $transactions=$pdo->query("SELECT * FROM transactions WHERE users_id=$user_id  ORDER BY amount ASC")->fetchAll();

        }
    }

    }

    $categories=$pdo->query("SELECT * FROM categories WHERE users_id=$user_id ")->fetchAll();
    $mt=$pdo->query("SELECT SUM(amount) FROM transactions WHERE users_id=$user_id AND `type`='income' ")->fetchColumn();
    $depense=$pdo->query("SELECT SUM(amount) FROM transactions WHERE users_id=$user_id AND `type`='expense' ")->fetchColumn();

    $mtac=$pdo->query("SELECT SUM(amount) FROM transactions WHERE users_id=$user_id AND `type`='income' AND MONTH(transaction_date)=MONTH(CURRENT_DATE())")->fetchColumn();
    $depenseac=$pdo->query("SELECT SUM(amount) FROM transactions WHERE users_id=$user_id AND `type`='expense' AND MONTH(transaction_date)=MONTH(CURRENT_DATE())")->fetchColumn();
    $solde=$pdo->query("SELECT SUM(
    CASE 
        WHEN type='income' THEN  amount
        ELSE  0
    END
)-SUM(
    CASE 
        WHEN type='expense' THEN amount  
        ELSE  0
    END
) FROM transactions WHERE users_id=$user_id;")->fetchColumn();
 ?>
 <div>
<p>total des revenus :<span><?=$mt?> dh</span></p>
</div>
<div>
    <p>total des depense : <span><?=$depense ?> dh</span></p>
    <p>solde actuel : <span><?=$solde?> dh</span> </p>
    <p>revenu de ce mois <span><?=$mtac?></span></p>
    <p>depense de ce mois <span><?=$depenseac?></span></p>
    <form  method="POST" action="dashboard.php">
        <p>filtre par categorie</p>
    <select name="categorie_id" id="">
        <option value="">all categorie</option>

        <?php foreach($categories as $categorie):?>
            <option value="<?=$categorie['id']?>"><?=$categorie['name']?></option>
                    <?php  endforeach;?>
    </select>
    <button type="submit">fitrer</button>

    </form>
    <form method="POST" action="dashboard.php" >
        <select name="mois" id="">
                    <option value="">all date</option>
              <?php foreach($mois as $moi):?>
                <option value="<?=$moi['number']?>"><?=$moi['name_months']?></option>
                <?php endforeach;?>
        </select>
        <button type="submit">feltrer</button>
    </form>
</div>
<div>
    <p>tri par montant </p>
    <form action="dashboard.php" method='POST'>
    <select name="montant" id="">
        <option value="decroissant">Decroissant</option>
        <option value="croissant">Croissant</option>
    </select>
    <button type="submit">tri</button>
    </form>
</div>
<div>
    <h2>tous les categorie</h2>
      <table>
        <tr>
        <th>name</th>
        <th>description</th>
        
        <?php foreach($categories as $categorie): ?>
            <tr>
                <td><?=htmlspecialchars($categorie['name']) ?></td>
                <td><?=htmlspecialchars($categorie['description']) ?></td>
                

                <td>
                <form action="modifiercategorie.php" method="GET">
                <input name="id" type='hidden' value="<?=$categorie['id']?>">
                <input type="submit" value="modifier"> 
                </form>
                </td>
                <td>
                    <form action="supprimercateogie.php" method="POST" onsubmit="return confirm('are you sure')">
                        <input name="id" type="hidden"  value="<?=$categorie['id']?>">
                       <input type="submit" value="supprimer"> 
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
    </table>
</div>
<div><h2>tous les transactions</h2>
    <table>
        <tr>
        <th>amount</th>
        <th>description</th>
        <th>type</th>
        <th>transaction_date</th></tr>
        <?php foreach($transactions as $transaction): ?>
            <tr>
                <td><?=htmlspecialchars($transaction['amount']) ?></td>
                <td><?=htmlspecialchars($transaction['description']) ?></td>
                <td><?=htmlspecialchars($transaction['type']) ?></td>
                <td><?=htmlspecialchars($transaction['transaction_date']) ?></td>

                <td>
                <form action="modifier.php" method="GET">
                <input name="id" type='hidden' value="<?=$transaction['id']?>">
                <input type="submit" value="modifier"> 
                </form>
                </td>
                <td>
                    <form action="supprimer.php" method="POST" onsubmit="return confirm('are you sure')">
                        <input name="id" type="hidden"  value="<?=$transaction['id']?>">
                       <input type="submit" value="supprimer"> 
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
    </table>
    </div>
   
    <form  method='POST' action="ajouterT.php">
        <button type="submit">ajouter transaction</button>
        <input type="number" name='amount' placeholder="amount">
        <input type="text" name='description' placeholder="description">
        <select name="categorie_id" id="categorie_id">
            <?php foreach($categories as $categorie):?>
            <option value="<?=$categorie['id']?>"><?=$categorie['name']?></option>
                    <?php endforeach;?>
        </select>
        <select name="type" id="type">
            <option value="income">Income</option>
            <option value="expense">Expense</option>
        </select>
    </form>

</body>
</html>