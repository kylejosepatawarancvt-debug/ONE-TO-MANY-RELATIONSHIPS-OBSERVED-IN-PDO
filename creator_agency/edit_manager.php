<?php 
require_once 'config/db_connect.php'; 

if(!isset($_GET['id'])) { header("Location: index.php"); exit(); }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM talent_managers WHERE manager_id = ?");
$stmt->execute([$id]);
$manager = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Manager</title>
    <style>
        body { background: #121212; color: white; padding: 40px; font-family: sans-serif; }
        form { width: 320px; display: flex; flex-direction: column; background: #1f1f1f; padding: 20px; border-radius: 8px; }
        input { margin-bottom: 15px; padding: 12px; background: #333; border: 1px solid #444; color: white; border-radius: 4px; }
        button { background: #03dac6; color: black; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Update Manager Details</h1>
    <form action="actions/update_manager.php" method="POST">
        <input type="hidden" name="manager_id" value="<?php echo $manager['manager_id']; ?>">
        <label>Manager Name:</label>
        <input type="text" name="manager_name" value="<?php echo htmlspecialchars($manager['manager_name']); ?>" required>
        <label>Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($manager['email']); ?>" required>
        <label>Specialization:</label>
        <input type="text" name="specialization" value="<?php echo htmlspecialchars($manager['specialization']); ?>">
        <button type="submit" name="updateBtn">Save Changes</button>
        <br>
        <a href="index.php" style="color: #bbb; text-align: center;">Cancel</a>
    </form>
</body>
</html>