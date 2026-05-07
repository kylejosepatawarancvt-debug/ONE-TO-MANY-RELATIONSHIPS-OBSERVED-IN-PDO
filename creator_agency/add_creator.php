<?php require_once 'config/db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Creator</title>
    <style>
        body { background: #121212; color: #e0e0e0; font-family: sans-serif; padding: 40px; }
        form { width: 300px; display: flex; flex-direction: column; }
        input, select, button { margin-bottom: 15px; padding: 10px; border-radius: 4px; border: 1px solid #333; }
        button { background: #03dac6; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Add Content Creator</h1>
    <form action="actions/insert_creator.php" method="POST">
        <input type="text" name="creator_name" placeholder="Creator Name" required>
        <input type="text" name="platform" placeholder="Platform (TikTok/YouTube)" required>
        <input type="number" name="followers" placeholder="Follower Count">
        
        <label>Assign to Manager:</label>
        <select name="manager_id" required>
            <?php
            $stmt = $pdo->query("SELECT manager_id, manager_name FROM talent_managers");
            while ($row = $stmt->fetch()) {
                echo "<option value='".$row['manager_id']."'>".$row['manager_name']."</option>";
            }
            ?>
        </select>
        <button type="submit" name="submitCreator">Register Creator</button>
    </form>
</body>
</html>