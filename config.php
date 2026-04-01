<?php
$server = 'localhost';
$database = 'ict_inventory';
$user = 'root';
$pass = '';

$pdo = new PDO("mysql:host=$server;dbname=$database", $user, $pass);
?>