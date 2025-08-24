
<?php

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $email = $_POST['email'];
    $userpassword = $_POST['userpassword'];

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        die("Valid Email required");
    }

    require "database.php";

    try {
        $stmt = $pdo->prepare("
            SELECT * FROM CREDENTIALS
            WHERE Email = :email
        ");

        $stmt->execute([":email" => $email]);

        $user = $stmt->fetch();
        // var_dump($user['Password']);
        // exit;

        if(!$user || !password_verify($userpassword, $user['Password'])){
            die("Invalid Credentails");
        }
            
        session_start(); //start session
        $_SESSION['user_id'] = $user['ID']; //create user id variable and assign currently logged in user
        header("Location: Index.php"); //redirect to index.php


    } catch (PDOException $e) {
        die("Error:". $e->getMessage());
    }
}else {
    header("Location: Index.php");
    exit;
}





/**
 * CLASS WORK
 * COMPLETE THE LOGIN CODE BASE
 */