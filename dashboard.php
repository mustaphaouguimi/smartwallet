<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
    echo $user_id;

    $transactions=$pdo->query("SELECT * FROM transactions WHERE users_id=$user_id ORDER BY transactions.transaction_date")->fetchAll(); ?>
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
            </tr>
            <?php endforeach; ?>
    </table>

</body>
</html>