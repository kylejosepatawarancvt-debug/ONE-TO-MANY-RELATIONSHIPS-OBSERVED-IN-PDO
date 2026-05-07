<?php require_once 'config/db_connect.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creator Agency | Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=JetBrains+Mono&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0d1117;
            --card-bg: #161b22;
            --accent-cyan: #03dac6;
            --accent-purple: #bb86fc;
            --error-red: #cf6679;
            --text-main: #e6edf3;
            --text-dim: #8b949e;
            --border-color: #30363d;
        }

        * { box-sizing: border-box; transition: all 0.2s ease; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 40px;
            line-height: 1.6;
        }

        h1 {
            font-weight: 700;
            letter-spacing: -1px;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        p.subtitle { color: var(--text-dim); margin-bottom: 30px; }

        /* Navigation Buttons */
        .nav-container { margin-bottom: 40px; display: flex; gap: 15px; }

        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9em;
            display: inline-flex;
            align-items: center;
        }

        .btn-primary { background: var(--accent-cyan); color: #000; }
        .btn-primary:hover { background: #02b3a3; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(3, 218, 198, 0.3); }

        /* Table Design */
        .table-container {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }

        table { width: 100%; border-collapse: collapse; text-align: left; }

        th {
            background: #21262d;
            padding: 18px;
            color: var(--accent-cyan);
            font-family: 'JetBrains+Mono', monospace;
            font-size: 0.85em;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border-color);
        }

        td { padding: 18px; border-bottom: 1px solid var(--border-color); vertical-align: middle; }

        tr:hover { background: rgba(255,255,255,0.02); }

        /* Status Tags */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75em;
            font-weight: 700;
            background: rgba(187, 134, 252, 0.1);
            color: var(--accent-purple);
            border: 1px solid rgba(187, 134, 252, 0.2);
        }

        .no-data { color: var(--text-dim); font-style: italic; font-size: 0.9em; }

        /* Action Links */
        .actions { display: flex; flex-direction: column; gap: 8px; }
        .action-group { display: flex; gap: 10px; align-items: center; }

        .link-edit { color: var(--accent-purple); text-decoration: none; font-size: 0.85em; font-weight: 600; }
        .link-edit:hover { text-decoration: underline; }

        .link-delete { color: var(--error-red); text-decoration: none; font-size: 0.85em; font-weight: 600; }
        .link-delete:hover { text-decoration: underline; }

        hr { border: 0; border-top: 1px solid var(--border-color); width: 100%; margin: 5px 0; }
    </style>
</head>
<body>

    <h1>Agency Control Center</h1>
    <p class="subtitle">Managing Digital Creators & Talent Managers</p>

    <div class="nav-container">
        <a href="add_manager.php" class="btn btn-primary">+ New Manager</a>
        <a href="add_creator.php" class="btn btn-primary">+ New Creator</a>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Manager Detail</th>
                    <th>Specialization</th>
                    <th>Assigned Creator</th>
                    <th>Platform</th>
                    <th>Management Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $query = "SELECT talent_managers.manager_id, talent_managers.manager_name, talent_managers.email, talent_managers.specialization, 
                                 creators.creator_id, creators.creator_name, creators.platform 
                          FROM talent_managers 
                          LEFT JOIN creators ON talent_managers.manager_id = creators.manager_id";
                
                $stmt = $pdo->query($query);
                while ($row = $stmt->fetch()) {
                    echo "<tr>";
                    // Manager Info Column
                    echo "<td>
                            <strong>" . htmlspecialchars($row['manager_name']) . "</strong><br>
                            <span style='font-size:0.8em; color:var(--text-dim);'>" . htmlspecialchars($row['email']) . "</span>
                          </td>";
                    
                    // Specialization Badge
                    echo "<td><span class='badge'>" . htmlspecialchars($row['specialization']) . "</span></td>";
                    
                    if ($row['creator_name']) {
                        echo "<td><strong>" . htmlspecialchars($row['creator_name']) . "</strong></td>";
                        echo "<td><code style='color:var(--accent-cyan); font-family:JetBrains Mono;'>" . htmlspecialchars($row['platform']) . "</code></td>";
                        
                        // Actions Column with cleaner spacing
                        echo "<td>
                                <div class='actions'>
                                    <div class='action-group'>
                                        <a href='edit_creator.php?id=".$row['creator_id']."' class='link-edit'>Edit Creator</a>
                                        <a href='actions/delete_creator.php?id=".$row['creator_id']."' class='link-delete' onclick='return confirm(\"Remove creator?\")'>Delete</a>
                                    </div>
                                    <hr>
                                    <div class='action-group'>
                                        <a href='edit_manager.php?id=".$row['manager_id']."' class='link-edit'>Edit Mgr</a>
                                        <a href='actions/delete_manager.php?id=".$row['manager_id']."' class='link-delete' onclick='return confirm(\"Delete Manager & Roster?\")'>Delete Mgr</a>
                                    </div>
                                </div>
                              </td>";
                    } else {
                        echo "<td colspan='2' class='no-data'>— No Active Roster —</td>";
                        echo "<td>
                                <div class='action-group'>
                                    <a href='edit_manager.php?id=".$row['manager_id']."' class='link-edit'>Edit Mgr</a>
                                    <a href='actions/delete_manager.php?id=".$row['manager_id']."' class='link-delete' onclick='return confirm(\"Delete Manager?\")'>Delete</a>
                                </div>
                              </td>";
                    }
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>