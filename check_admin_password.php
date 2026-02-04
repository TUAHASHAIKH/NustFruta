<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "nustfruta";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $admin_username = $_POST['admin_username'];
    $admin_password = $_POST['admin_password'];
    $role = $_POST['role'];

    // Hardcoded admin credentials (for initial access)
    if ($admin_username === 'tuaha' && $admin_password === '1234' && $role === 'admin') {
        $_SESSION['user_id'] = 0;
        $_SESSION['username'] = 'tuaha';
        $_SESSION['role'] = 'admin';
        header("Location: admin.php");
        exit();
    }

    // Query to fetch user based on username and role
    $sql = "SELECT * FROM admin_users WHERE username = '$admin_username' AND role = '$role'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($admin_password, $row['password_hash'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];

            // Redirect based on role
            if ($role == 'admin') {
                header("Location: admin.php");
            } else if ($role == 'delivery_boy') {
                header("Location: delivery_boy.php");
            }
            exit();
        } else {
            header("Location: adminlogin.php?error=invalid_password");
            exit();
        }
    } else {
        header("Location: adminlogin.php?error=invalid_password");
        exit();
    }
}

// Close connection
$conn->close();
?>
