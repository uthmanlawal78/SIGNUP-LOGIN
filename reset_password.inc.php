<?php
session_start();
require "database.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];

    // Check if email exists
    $stmt = $pdo->prepare("SELECT * FROM CREDENTIALS WHERE Email = :email");
    $stmt->execute([":email" => $email]);
    $user = $stmt->fetch();

    if (!$user) {
        die("No account found with that email.");
    } else {
        // For demo: Show reset form directly (in production, send email with token)
        $_SESSION['reset_email'] = $email;
        header("Location: set_new_password.php");
        exit;
    }
}
?>
