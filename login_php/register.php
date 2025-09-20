<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $mail = $_POST['mail'];

    //vérifier si le login existe déjà en utilisant bind_param pour eviter les injonctions SQL
    $stmt = $conn->prepare("SELECT user_id FROM user WHERE user_login=?"); #requête préparée
    $stmt->bind_param("s", $login);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "Utilisateur déjà existant";
    } else {
        //calcul auto-incrément compte_id
        $result = $conn->query("SELECT MAX(user_compte_id) AS max_id FROM user");
        $row = $result->fetch_assoc();
        $new_compte_id = ($row['max_id'] ?? 0) + 1;

        $stmt = $conn->prepare("INSERT INTO user (user_login, user_password, user_compte_id, user_mail) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssis", $login, $password, $new_compte_id, $mail);
        if ($stmt->execute()) {
            echo "Utilisateur créé";
        } else {
            echo "Erreur: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>
