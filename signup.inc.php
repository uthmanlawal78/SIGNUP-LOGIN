<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $userpassword = $_POST['userpassword'];

    /**
     * Name, email, password must nnot be empty
     * Email must be valid
     * Password must be at least 8 characters long
     * password must contain at least one letter
     * password must contain at least one number
     */

    if (empty($name)){
        die("UserName is required.");
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        die("Invalid email format.");
    }
    if (empty($userpassword)) {
        die("Password is required.");
    }
    if (strlen($userpassword) < 8) {
        die("Password must be at least 8 characters long.");
    }
    if (!preg_match("/[a-z]/i", $userpassword)) {
        die("Password must contain at least one letter!");
    }
    if (!preg_match("/[0-9]/", $userpassword)) {
        die("Password must contain at least one number!");
    }
    // Add special characters
    if (!preg_match("/[\W_]/", $userpassword)) {
        die("Password must contain at least one special character!");
    }
    if ($_POST['userpassword'] !== $_POST['confirmpassword']) {
        die("Passwords do not match!");
    }

    $hashedPassword = password_hash($userpassword, PASSWORD_DEFAULT);


    require "database.php";

    try {
        $stmt = $pdo->prepare("
        INSERT INTO CREDENTIALS (Username, Email, Password) 
        VALUES (:username, :email, :password)
        ");

        if($stmt->execute([
            ":username" => $name,
            ":email" => $email,
            ":password" => $hashedPassword
        ])) {
            echo "Signup successful! You can now <a href='login.php'>login</a>.";
        }
    } catch (PDOException $e) {
        die("error: " . $e->getMessage());
    }


}else {
    header("Location: index.php");
    exit;
}