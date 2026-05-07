<?php
require_once '../config/db_connect.php';

if (isset($_POST['submitCreator'])) {
    $name = $_POST['creator_name'];
    $platform = $_POST['platform'];
    $followers = $_POST['followers'];
    $manager_id = $_POST['manager_id'];

    $sql = "INSERT INTO creators (creator_name, platform, follower_count, manager_id) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute([$name, $platform, $followers, $manager_id])) {
        header("Location: ../index.php?msg=creator_added");
    }
}
?>