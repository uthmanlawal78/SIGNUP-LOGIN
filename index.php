<?php
require "database.php";
/**
 * Accept users credentials
 * validate credentials
 * Insert credentials into database
 * LOGIN
 * Accept users crdentials
 * Validate credentials
 * Check if user exists
 * If user exists, show a login message else show invalid credentionls
 * LOGOUT
 * 
 */
session_start();
    if(isset($_SESSION['user_id'])) {
        require "database.php";
        $stmt = $pdo->prepare("SELECT * FROM CREDENTIALS WHERE ID = :id");
        $stmt->execute([":id" => $_SESSION['user_id']]);
        $user = $stmt->fetch();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #89f7fe 0%, #66a6ff 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
            text-align: center;
        }
        h1 {        
            color: #007bff;
            margin-bottom: 18px;
        }
        a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            margin: 0 8px;
            transition: color 0.2s;
        }
        a:hover {
            color: #0056b3;
            text-decoration: underline;
        }
        p {
            font-size: 18px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <?php if(isset($_SESSION['user_id'])):?>
        <h1>HELLO <?php echo htmlspecialchars($user['Username']); ?></h1>

        <p>Welcome back!</p>
        <p>
            <a href="dashboard.php">Dashboard</a>
            <a href="logout.php">Logout</a>
        </p>
    <?php else:?>
    <div class="container">
        <h1>Hello world!</h1>
        <p>
            <a href="signup.php">SignUp</a> or <a href="login.php">Login</a>
        </p>
    </div>
    <?php endif; ?>
</body>
</html>