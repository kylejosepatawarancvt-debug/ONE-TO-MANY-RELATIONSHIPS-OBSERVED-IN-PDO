<?php 
require_once 'config/db_connect.php'; 

if(!isset($_GET['id'])) { header("Location: index.php"); exit(); }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM creators WHERE creator_id = ?");
$stmt->execute([$id]);
$creator = $stmt->fetch();

if (!$creator) { echo "Creator not found."; exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Creator</title>
    <style>
        body { background: #121212; color: white; padding: 40px; font-family: sans-serif; }
        form { width: 350px; display: flex; flex-direction: column; background: #1f1f1f; padding: 20px; border-radius: 8px; }
        label { margin-top: 10px; color: #03dac6; font-size: 0.9em; }
        input, select { margin-bottom: 15px; padding: 12px; background: #333; border: 1px solid #444; color: white; border-radius: 4px; }
        button { background: #03dac6; color: black; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; margin-top: 10px; }
        .cancel { color: #bbb; text-align: center; margin-top: 15px; text-decoration: none; font-size: 0.9em; }
    </style>
</head>
<body>
    <h1>Update Creator Details</h1>
    <form action="actions/update_creator.php" method="POST">
        <input type="hidden" name="creator_id" value="<?php echo $creator['creator_id']; ?>">
        
        <label>Creator Name</label>
        <input type="text" name="creator_name" value="<?php echo htmlspecialchars($creator['creator_name']); ?>" required>
        
        <label>Platform</label>
        <input type="text" name="platform" value="<?php echo htmlspecialchars($creator['platform']); ?>" required>
        
        <label>Follower Count</label>
        <input type="number" name="follower_count" value="<?php echo $creator['follower_count']; ?>">

        <label>Assigned Manager</label>
        <select name="manager_id" required>
            <?php
            $mgrStmt = $pdo->query("SELECT manager_id, manager_name FROM talent_managers");
            while ($mgr = $mgrStmt->fetch()) {
                $selected = ($mgr['manager_id'] == $creator['manager_id']) ? "selected" : "";
                echo "<option value='".$mgr['manager_id']."' $selected>".$mgr['manager_name']."</option>";
            }
            ?>
        </select>

        <button type="submit" name="updateCreatorBtn">Update Creator</button>
        <a href="index.php" class="cancel">Cancel</a>
    </form>
</body>
</html>