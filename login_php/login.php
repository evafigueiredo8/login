<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM user WHERE user_login=? AND user_password=?");
    $stmt->bind_param("ss", $login, $password); 
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Connexion réussie";
    } else {
        echo "Échec";
    }

    $stmt->close();
    $conn->close();
}
?>
