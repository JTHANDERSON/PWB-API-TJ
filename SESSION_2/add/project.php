<?php

// $nom = "sam";
echo("Bonjour " .$_POST["label"]);

var_dump($_POST);

$sql = "INSERT INTO `projet` (`id`, `label`, `content`, `category`) VALUES (NULL, '".$_POST["label"]."', '".$_POST["content"]."', '".$_POST["category"]."');";
echo $sql;

$host = 'localhost';
$db   = 'portfolio';
$user = 'portfolio';
$pass = "Q)UG)dYE]tw6rg)]";
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
$pdo = new PDO($dsn, $user, $pass, $options);   
$pdo->query($sql);