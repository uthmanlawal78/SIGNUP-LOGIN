<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <style>
        body {
            background: linear-gradient(120deg, #89f7fe 0%, #66a6ff 100%);
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .reset-container {
            background: #fff;
            padding: 36px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(102,166,255,0.12);
            min-width: 320px;
            text-align: center;
        }
        input[type="email"], input[type="submit"] {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #b3d1ff;
            font-size: 16px;
            margin-bottom: 15px;
            width: 100%;
        }
        input[type="submit"] {
            background: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        input[type="submit"]:hover {
            background: #0056b3;
        }
        a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
            margin-top: 10px;
            display: inline-block;
        }
    </style>
</head>
<body>

    <div class="reset-container">
        <h2>Reset Password</h2>
        <form action="reset_password.inc.php" method="post">
            <input type="email" name="email" placeholder="Enter your email" required>
            <input type="submit" value="Reset">

        </form>
        <a href="login.php">Back to Login</a>
    </div>
</body>
</html>