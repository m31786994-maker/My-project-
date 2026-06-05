<?php
// view.php - ሁሉንም ተመዝጋቢዎች ለማየት
$conn = mysqli_connect("127.0.0.1", "root", "", "register");
$result = mysqli_query($conn, "SELECT * FROM stud ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Registrations</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { width: 80%; margin: 20px auto; border-collapse: collapse; background: white; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #2ab; color: white; }
    </style>
</head>
<body>
    <h2 style="text-align:center; color:white;">Registered Users</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Age</th>
            <th>Email</th>
            <th>Department</th>
            <th>Registered On</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['Full_name']); ?></td>
            <td><?php echo $row['Age']; ?></td>
            <td><?php echo htmlspecialchars($row['Email']); ?></td>
            <td><?php echo $row['Department']; ?></td>
            <td><?php echo $row['created_at']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <div style="text-align:center; margin:20px;">
        <a href="project.html" style="color:white;">← Back to Registration</a>
    </div>
</body>
</html>