<?php
session_start();
require "database.php";

if (!isset($_SESSION['reset_email'])) {
    header("Location: reset_password.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Password strength checks
    if (strlen($new_password) < 8) {
       die("Password must be at least 8 characters long.");
    } elseif (!preg_match("/[a-z]/i", $new_password)) {
        die("Password must contain at least one letter!");
    } elseif (!preg_match("/[0-9]/", $new_password)) {
        die("Password must contain at least one number!");
    } elseif (!preg_match("/[\W_]/", $new_password)) {
        die("Password must contain at least one special character!");
    } elseif ($new_password !== $confirm_password) {
        die("Passwords do not match!");
    } else {
        $hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE CREDENTIALS SET Password = :password WHERE Email = :email");
        if ($stmt->execute([
            ":password" => $hashedPassword,
            ":email" => $_SESSION['reset_email']
        ])) {
            // Clear the session variable after successful reset
            unset($_SESSION['reset_email']);
            echo "Reset successful! You can now <a href='login.php'>login</a>.";
            exit;
        } else {
            die("Failed to reset password. Please try again.");
        }
    }
}
?>
