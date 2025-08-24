<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Set New Password</title>
    <style>
        body {
            background: linear-gradient(120deg, #f6d365 0%, #fda085 100%);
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
        input[type="password"], input[type="submit"] {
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
        .message {
            color: #d9534f;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <h2>Set New Password</h2>
        <form action="set_new_password.inc.php" method="post">
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            <input type="submit" value="Reset Password">
        </form>
    </div>
</body>
</html>