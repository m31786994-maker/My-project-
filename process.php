<?php
// process.php
session_start();

// የውሂብ ጎታ ግንኙነት
$conn = mysqli_connect("127.0.0.1", "root", "", "register");

if(!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ፎርሙ ተልኳል እንደሆነ ማረጋገጥ
if(isset($_POST['submit'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $age = (int)$_POST['age'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    
    // የማረጋገጫ ስህተቶች
    $errors = [];
    
    if(empty($fullname)) {
        $errors[] = "Full name is required";
    }
    if($age < 18 || $age > 40) {
        $errors[] = "Age must be between 18 and 40";
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    // ምንም ስህተት ከሌለ ወደ ውሂብ ጎታ አስገባ
    if(empty($errors)) {
        $sql = "INSERT INTO stud (Full_name, Age, Email, Department) 
                VALUES ('$fullname', $age, '$email', '$department')";
        
        if(mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "Registration successful!";
            header("Location: success.php");
            exit();
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
    } else {
        // ስህተቶችን አሳይ
        foreach($errors as $error) {
            echo "<p style='color:red'>$error</p>";
        }
        echo "<a href='project.html'>Go Back</a>";
    }
}

mysqli_close($conn);
?>