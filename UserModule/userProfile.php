<?php
session_start();
require_once "dbconnection.php";


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

$sql = "SELECT id, username, email, phone_no FROM userinfo WHERE username = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
} else {
    echo "User data not found.";
    exit();
}

// Initials for the profile circle
$initial = strtoupper(substr($user['username'], 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Details | Stationery Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #ffde59;
            --card-glass: rgba(26, 26, 26, 0.85); /* Semi-transparent black */
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            /* Full Page Background Image with Dark Overlay */
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.85)), 
                        url('Images/background3.jpg'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* --- Navbar --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 50px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo { font-size: 22px; font-weight: 700; color: white; text-decoration: none; }
        .logo span { color: var(--accent); }

        .nav-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            margin-left: 20px;
            font-size: 15px;
            transition: 0.3s;
        }
        .nav-links a:hover { color: var(--accent); }

        /* --- Centered Profile Card --- */
        .main-wrapper {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .profile-card {
            background: var(--card-glass);
            backdrop-filter: blur(10px);
            padding: 45px;
            border-radius: 28px;
            border: 1px solid rgba(255, 222, 89, 0.2);
            width: 100%;
            max-width: 480px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.6);
            text-align: center;
            animation: slideUp 0.8s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .avatar-large {
            width: 95px;
            height: 95px;
            background: var(--accent);
            color: #000;
            font-size: 40px;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 0 25px rgba(255, 222, 89, 0.3);
            border: 4px solid rgba(255, 255, 255, 0.1);
        }

        .card-title {
            font-size: 24px;
            margin-bottom: 35px;
            letter-spacing: 1px;
            font-weight: 600;
            color: white;
        }

        /* --- Data Row Styling --- */
        .data-grid { text-align: left; }

        .data-row {
            background: rgba(255, 255, 255, 0.05);
            padding: 14px 22px;
            border-radius: 15px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: 0.3s;
        }

        .data-row:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(5px);
        }

        .label {
            font-size: 11px;
            text-transform: uppercase;
            color: var(--accent);
            font-weight: 600;
            letter-spacing: 1.5px;
        }

        .value {
            font-size: 15px;
            color: #ffffff;
            font-weight: 400;
        }

        .btn-logout {
            margin-top: 35px;
            display: inline-block;
            color: #ff7675;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 12px 40px;
            border: 1px solid #ff7675;
            border-radius: 50px;
            transition: 0.4s;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-logout:hover {
            background: #ff7675;
            color: white;
            box-shadow: 0 10px 20px rgba(255, 118, 117, 0.3);
        }
    </style>
</head>
<body>

    <nav class="navbar">
         <div class="logo">🖋️ <span>Stationery</span>Store</div>
        <div class="nav-links">
            <a href="dashboard.php">Home</a>
            
        </div>
    </nav>

    <div class="main-wrapper">
        <div class="profile-card">
            <div class="avatar-large"><?php echo $initial; ?></div>
            <h2 class="card-title">Profile Information</h2>

            <div class="data-grid">
                <div class="data-row">
                    <span class="label">User ID</span>
                    <span class="value">#<?php echo htmlspecialchars($user['id']); ?></span>
                </div>

                <div class="data-row">
                    <span class="label">Username</span>
                    <span class="value"><?php echo htmlspecialchars($user['username']); ?></span>
                </div>

                <div class="data-row">
                    <span class="label">Email</span>
                    <span class="value"><?php echo htmlspecialchars($user['email']); ?></span>
                </div>

                <div class="data-row">
                    <span class="label">Phone</span>
                    <span class="value"><?php echo htmlspecialchars($user['phone_no'] ?? 'Not Provided'); ?></span>
                </div>
            </div>

            <a href="login.php" class="btn-logout">Logout Account</a>
        </div>
    </div>

</body>
</html>