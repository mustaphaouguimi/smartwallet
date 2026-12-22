<?php
require 'config/database.php';
echo $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(). ' users' . PHP_EOL;
