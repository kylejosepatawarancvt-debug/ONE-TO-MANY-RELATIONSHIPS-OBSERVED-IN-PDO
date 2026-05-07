<?php
require_once '../config/db_connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // We only delete from the creators table
        $sql = "DELETE FROM creators WHERE creator_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        header("Location: ../index.php?msg=creator_deleted");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>