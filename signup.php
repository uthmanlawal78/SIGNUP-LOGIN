<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp Page</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(120deg, #6dd5ed 0%, #2193b0 100%);
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            display: flex;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(33,147,176,0.18);
            overflow: hidden;
            max-width: 800px;
            width: 100%;
        }
        .welcome-section {
            background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
            color: #fff;
            flex: 1.2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 30px;
            text-align: center;
        }
        .welcome-section img {
            margin-top: 30px;
            width: 80px;
            opacity: 0.85;
        }
        .form-section {
            flex: 1.8;
            padding: 40px 40px 30px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-section h2 {
            margin-bottom: 25px;
            color: #2193b0;
            font-weight: 600;
            letter-spacing: 1px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .input-group {
            display: flex;
            align-items: center;
            background: #f3f8fa;
            border-radius: 6px;
            padding: 8px 12px;
            border: 1px solid #e0e7ef;
            transition: border 0.2s;
        }
        .input-group:focus-within {
            border: 1.5px solid #2193b0;
        }
        .icon {
            font-size: 20px;
            margin-right: 10px;
            color: #2193b0;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            border: none;
            background: transparent;
            outline: none;
            font-size: 16px;
            width: 100%;
            padding: 10px 0;
            color: #333;
        }
        button[type="submit"] {
            margin-top: 10px;
            padding: 12px;
            background: linear-gradient(90deg, #2193b0 0%, #6dd5ed 100%);
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(33,147,176,0.08);
        }
        button[type="submit"]:hover {
            background: linear-gradient(90deg, #6dd5ed 0%, #2193b0 100%);
        }
        .login-link {
            margin-top: 12px;
            text-align: center;
            font-size: 15px;
        }
        .login-link a {
            color: #2193b0;
            text-decoration: underline;
            font-weight: 500;
        }
        @media (max-width: 700px) {
            .container {
                flex-direction: column;
                max-width: 95vw;
            }
            .welcome-section, .form-section {
                padding: 30px 18px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="welcome-section">
            <h1>Welcome!</h1>
            <p>Join our community and start your journey today.</p>
            <img src="https://img.icons8.com/ios-filled/100/ffffff/add-user-group-man-man.png" alt="Welcome" />
        </div>
        <div class="form-section">
            <h2>Create Account</h2>
            <form action="signup.inc.php" method="post">
                <div class="input-group">
                    <span class="icon">&#128100;</span>
                    <input type="text" name="name" placeholder="Name" required>
                </div>
                <div class="input-group">
                    <span class="icon">&#9993;</span>
                    <input type="email" name="email" placeholder="Email" required>
                </div>
                <div class="input-group">
                    <span class="icon">&#128274;</span>
                    <input type="password" name="userpassword" placeholder="Password" required>
                </div>
                <div class="input-group">
                    <span class="icon">&#128274;</span>
                    <input type="password" name="confirmpassword" placeholder="Confirm Password" required>
                </div>
                <button type="submit">Sign Up</button>
                <p class="login-link">Already have an account? <a href="login.php">Login</a></p>
            </form>
        </div>
    </div>
</body>
</html>