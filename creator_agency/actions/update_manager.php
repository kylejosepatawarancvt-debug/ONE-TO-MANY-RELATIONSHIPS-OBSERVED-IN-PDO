<?php
require_once '../config/db_connect.php';

if (isset($_POST['updateBtn'])) {
    $id = $_POST['manager_id'];
    $name = $_POST['manager_name'];
    $email = $_POST['email'];
    $spec = $_POST['specialization'];

    try {
        $sql = "UPDATE talent_managers SET manager_name = ?, email = ?, specialization = ? WHERE manager_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $email, $spec, $id]);
        
        header("Location: ../index.php?msg=updated");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>