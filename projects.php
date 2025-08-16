<?php
include "connectdb.php";

$stmt = $db->query("SELECT pid, title, `start date`, `end date`, `short description`, phase, uid FROM projects");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Projects List</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
    </style>
</head>
<body>
    <h1>Projects</h1>
    <table>
        <tr>
            <th>PID</th>
            <th>Title</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Short Description</th>
            <th>Phase</th>
            <th>User ID</th>
        </tr>
        <?php foreach ($projects as $project): ?>
        <tr>
            <td><?php echo htmlspecialchars($project['pid']); ?></td>
            <td><?php echo htmlspecialchars($project['title']); ?></td>
            <td><?php echo htmlspecialchars($project['start date']); ?></td>
            <td><?php echo htmlspecialchars($project['end date']); ?></td>
            <td><?php echo htmlspecialchars($project['short description']); ?></td>
            <td><?php echo htmlspecialchars($project['phase']); ?></td>
            <td><?php echo htmlspecialchars($project['uid']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
