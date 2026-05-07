<?php
require_once '../config/db_connect.php';

if (isset($_POST['updateCreatorBtn'])) {
    $id = $_POST['creator_id'];
    $name = $_POST['creator_name'];
    $platform = $_POST['platform'];
    $followers = $_POST['follower_count'];
    $manager_id = $_POST['manager_id'];

    try {
        $sql = "UPDATE creators SET creator_name = ?, platform = ?, follower_count = ?, manager_id = ? WHERE creator_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $platform, $followers, $manager_id, $id]);
        
        header("Location: ../index.php?msg=creator_updated");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>