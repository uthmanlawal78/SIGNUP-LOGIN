<?php

$dsn = "mysql:host=localhost;dbname=users";
$username = "root";
$password = "demo";


try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //  $stmt = $pdo->prepare("
    //         CREATE TABLE CREDENTIALS(
    //             ID INT AUTO_INCREMENT PRIMARY KEY,
    //             Username VARCHAR(255) NOT NULL,
    //             Email VARCHAR(255) UNIQUE NOT NULL,
    //             Password VARCHAR(255) NOT NULL
    //         )");

    // if ($stmt->execute()) {
    //     echo "Table CREDENTIALS created successfully";
    // } else {
    //     echo "Failed to create table CREDENTIALS";
    // }
    // //echo "Database connection successful";
    // //echo "Database connection successful";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
