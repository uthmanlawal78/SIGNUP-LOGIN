<?php
session_start();
require "database.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch user info
$stmt = $pdo->prepare("SELECT * FROM CREDENTIALS WHERE ID = :id");
$stmt->execute([":id" => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    // User not found, force logout
    session_destroy();
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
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
    max-width: 900px;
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
.info-section {
    flex: 1.8;
    padding: 40px 40px 30px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
}
.info-section h2 {
    margin-bottom: 25px;
    color: #2193b0;
    font-weight: 600;
    letter-spacing: 1px;
}
.info-card {
    background: #f3f8fa;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    padding: 24px 20px;
    margin-bottom: 20px;
    width: 100%;
    font-size: 18px;
}
.theme-btn {
    margin-top: 8px;
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    background: linear-gradient(90deg, #2193b0 0%, #6dd5ed 100%);
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s, box-shadow 0.2s;
    box-shadow: 0 2px 8px rgba(33,147,176,0.08);
}
.theme-btn:hover {
    background: linear-gradient(90deg, #6dd5ed 0%, #2193b0 100%);
}
.dashboard-links {
    margin-top: 18px;
    text-align: left;
}
.dashboard-links a {
    color: #2193b0;
    text-decoration: underline;
    font-weight: 500;
    margin-right: 16px;
    font-size: 16px;
    transition: color 0.2s;
}
.dashboard-links a:hover {
    color: #0056b3;
}
@media (max-width: 700px) {
    .container {
        flex-direction: column;
        max-width: 95vw;
    }
    .welcome-section, .info-section {
        padding: 30px 18px;
        align-items: center;
    }
    .info-card {
        font-size: 16px;
    }
}
body.dark {
    background: linear-gradient(120deg, #232526 0%, #414345 100%);
}
.container.dark {
    background: #232526;
    color: #f1f1f1;
}
.container.dark .info-section h2,
.container.dark .dashboard-links a {
    color: #66a6ff;
}
.container.dark .dashboard-links a:hover {
    color: #89f7fe;
}
.container.dark .info-card {
    background: #232526;
    color: #f1f1f1;
    box-shadow: 0 2px 8px rgba(102,166,255,0.12);
}
    </style>
</head>
<body>
    <div class="container" id="dashboard-container">
        <div class="welcome-section">
            <h1>Welcome, <?php echo htmlspecialchars($user['Username']); ?>!</h1>
            <div id="greeting" style="font-size:20px; margin-bottom:10px;"></div>
            <img src="https://img.icons8.com/ios-filled/100/ffffff/user-group-man-man.png" alt="Dashboard" />
        </div>
        <div class="info-section">
            <h2>Your Info</h2>
            <div class="info-card">
                <p><strong>Email:</strong> <?php echo htmlspecialchars($user['Email']); ?></p>
                <p><strong>User ID:</strong> <?php echo htmlspecialchars($user['ID']); ?></p>
            </div>
            <button class="theme-btn" onclick="toggleTheme()">Toggle Theme</button>
            <div class="dashboard-links">
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
    <script>
        function updateGreeting() {
            const now = new Date();
            const hours = now.getHours();
            let greet = "";
            if (hours < 12) {
                greet = "Good Morning";
            } else if (hours < 18) {
                greet = "Good Afternoon";
            } else {
                greet = "Good Evening";
            }
            document.getElementById("greeting").innerText = greet + ", " + "<?php echo htmlspecialchars($user['Username']); ?>!";
        }
        setInterval(updateGreeting, 1000);
        updateGreeting();

        // Dark mode toggle
        function toggleTheme() {
            document.body.classList.toggle("dark");
            const container = document.querySelector(".container");
            if (container) {
                container.classList.toggle("dark");
            }
        }
    </script>
</body>
</html>