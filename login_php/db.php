<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "2025_m1";

$conn = new mysqli($host, $user, $password, $dbname);

#gérer les erreurs de connection à la bdd
if ($conn->connect_error) {
    die("Connexion échouée: " . $conn->connect_error);
}
?>
