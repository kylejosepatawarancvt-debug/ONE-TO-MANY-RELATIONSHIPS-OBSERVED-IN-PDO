<?php
require_once '../config/db_connect.php';

if (isset($_POST['addManagerBtn'])) {
    $name = $_POST['manager_name'];
    $email = $_POST['email'];
    $spec = $_POST['specialization'];

    try {
        $sql = "INSERT INTO talent_managers (manager_name, email, specialization) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $spec]);

        header("Location: ../index.php?msg=manager_added");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>