<?php
session_start();
if(!isset($_SESSION['message'])) {
    header("Location: project.html");
    exit();
}
$message = $_SESSION['message'];
unset($_SESSION['message']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="cont" style="text-align:center; max-width:500px; margin:100px auto;">
        <h1 style="color:green;">✓ <?php echo $message; ?></h1>
        <p>You have successfully registered!</p>
        <a href="project.html" style="color:blue;">Go back to Home</a>
    </div>
</body>
</html>