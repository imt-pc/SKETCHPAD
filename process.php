<?php
session_start();

// --- Database Connection Config ---
$db_host = "localhost";
$db_user = "root";       // XAMPP default
$db_pass = "";           // XAMPP default
$db_name = "thesis_db";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// ==========================================
// --- Handling Registration ---    
// ==========================================
if (isset($_POST['register'])) {
    // Collect and Sanitize input
    $firstname = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastname  = mysqli_real_escape_string($conn, $_POST['lastname']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    
    // Hash password for security
    $pass_raw  = $_POST['password'];
    if(strlen($pass_raw) < 6) {
         header("Location: index.php?error=Password must be at least 6 characters.");
         exit();
    }
    $pass_hash = password_hash($pass_raw, PASSWORD_DEFAULT);

    // 1. Check if email already exists
    $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email='$email' LIMIT 1");
    if(mysqli_num_rows($check_email) > 0) {
        header("Location: index.php?error=This email is already registered.");
        exit();
    }

    // 2. Insert new user
    // (Ensure your 'users' table has firstname/lastname/email columns!)
    // If not, see the updated SQL below.
    $sql = "INSERT INTO users (firstname, lastname, email, password) 
            VALUES ('$firstname', '$lastname', '$email', '$pass_hash')";

    if (mysqli_query($conn, $sql)) {
        // Redirect back to index, showing login form and success msg
        header("Location: index.php?msg=registered");
    } else {
        // Database error
        header("Location: index.php?error=Registration failed. Please try again.");
    }
    exit();
}

// ==========================================
// --- Handling Login ---
// ==========================================
if (isset($_POST['login'])) {
    // Collect and Sanitize input
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass  = $_POST['password'];

    // Find user by email
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
    $row = mysqli_fetch_assoc($result);

    // Verify user and password hash
    if ($row && password_verify($pass, $row['password'])) {
        // Success: Set session variables
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_email'] = $row['email'];
        $_SESSION['user_full_name'] = $row['firstname'] . ' ' . $row['lastname'];

        // Redirect to protected dashboard
        header("Location: dashboard.php");
    } else {
        // Failure: Redirect with error message
        header("Location: index.php?error=Invalid email or password.");
    }
    exit();
}

// If someone accesses process.php directly, send them away
header("Location: index.php");
exit();
?>