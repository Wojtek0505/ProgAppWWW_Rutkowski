<?php

$host = 'localhost';
$port = 3306;
$dbname = 'moja_strona_lab9';
$username = 'twoj_uzytkownik';
$password = 'twoje_haslo';

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_EMULATE_PREPARES => false,
];

$pdo_admin = new PDO($dsn, $username, $password, $options);

$login_admin = 'twoj_login';
$haslo_admin_hash = 'tutaj_wklej_hash_hasla';
