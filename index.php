<?php
$host = 'db';   // nome servizio docker
$db = 'appdb';
$user = 'appuser';
$pass = 'apppassword';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    echo "<h1>Connessione al database riuscita!</h1>";
} catch (PDOException $e) {
    echo "<h1>Connessione fallita:</h1><p>" . $e->getMessage() . "</p>";
}
?>