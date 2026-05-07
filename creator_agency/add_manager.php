<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Manager</title>
    <style>
        body { background: #121212; color: white; padding: 40px; font-family: sans-serif; }
        form { width: 320px; display: flex; flex-direction: column; background: #1f1f1f; padding: 20px; border-radius: 8px; }
        input { margin-bottom: 15px; padding: 12px; background: #333; border: 1px solid #444; color: white; border-radius: 4px; }
        button { background: #03dac6; color: black; padding: 12px; border: none; border-radius: 4px; font-weight: bold; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Register New Manager</h1>
    <form action="actions/insert_manager.php" method="POST">
        <input type="text" name="manager_name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="specialization" placeholder="Specialization (e.g. Gaming, Beauty)">
        <button type="submit" name="addManagerBtn">Register Manager</button>
        <br>
        <a href="index.php" style="color: #bbb; text-align: center; text-decoration: none;">Back to Dashboard</a>
    </form>
</body>
</html>