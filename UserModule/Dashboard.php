<?php
session_start();


if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery Store | Home</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style type="text/css">
        :root {
            --accent: #ffde59; 
            --dark-bg: #1a1a1a;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Times New Roman", Times, serif;
        }

        body {
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.8)), url(Images/background3.jpg);
            height: 100vh;
            background-size: cover;
            background-position: center;
            overflow: hidden; 
        }

        /* --- Header & Navigation --- */
        .header {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px); 
            -webkit-backdrop-filter: blur(15px);
            padding: 0 50px;
            height: 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .header .logo {
            color: white;
            font-size: 28px; 
            font-weight: bold;
            letter-spacing: 1px;
        }

        .header .logo span { 
            color: var(--accent); 
            text-shadow: 0 0 10px rgba(255, 222, 89, 0.3); 
        }

        .nav-container {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        ul {
            list-style-type: none;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        ul li a {
            text-decoration: none;
            color: rgba(255, 255, 255, 0.8);
            padding: 8px 16px;
            font-size: 17px;
            font-weight: 500;
            border-radius: 5px;
            transition: 0.4s ease;
            font-family: 'Poppins', sans-serif;
        }

        ul li a:hover, ul li.active a {
            background-color: #fff;
            color: #000;
            box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
        }

        /* --- Profile Dropdown Styling --- */
        .profile-dropdown {
            position: relative;
            display: inline-block;
            margin-left: 10px;
        }

        .profile-trigger {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 6px 15px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: 0.3s;
        }

        .profile-trigger:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: var(--accent);
        }

        .avatar {
            width: 32px;
            height: 32px;
            background: var(--accent);
            color: #000;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
        }

        .user-name {
            color: #fff;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            top: 110%;
            background-color: #fff;
            min-width: 230px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            border-radius: 12px;
            z-index: 1100;
            overflow: hidden;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .profile-dropdown:hover .dropdown-content {
            display: block;
        }

        .dropdown-header {
            padding: 15px 20px;
            background: #fdfdfd;
            border-bottom: 1px solid #eee;
        }

        .dropdown-header p.full-name {
            font-weight: 700;
            color: #1a1a1a;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
        }

        .dropdown-header p.status-tag {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 2px;
        }

        .dropdown-content a {
            color: #333;
            padding: 12px 20px;
            text-decoration: none;
            display: block;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: 0.2s;
            text-align: left;
        }

        .dropdown-content a:hover {
            background-color: #fffde7;
            color: #d4af37;
            padding-left: 25px;
        }

        .dropdown-content .logout-link {
            color: #ff7675;
            border-top: 1px solid #f9f9f9;
        }

        .dropdown-content .logout-link:hover {
            background-color: #fff5f5;
            color: #d63031;
        }

        /* --- Main Title Content --- */
        .title {
            position: absolute;
            top: 55%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            width: 90%;
            animation: fadeIn 1.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translate(-50%, -45%); }
            to { opacity: 1; transform: translate(-50%, -50%); }
        }

        .title h1 {
            color: #fff;
            font-size: 70px;
            font-weight: 700;
            margin-bottom: 10px;
            letter-spacing: 3px;
            text-shadow: 2px 2px 15px rgba(0,0,0,0.6);
        }

        .welcome-msg {
            color: rgba(255, 255, 255, 0.9);
            font-size: 24px;
            font-weight: 300;
            margin-bottom: 40px;
        }

        .welcome-msg span {
            font-weight: 600;
            color: var(--accent);
        }

        .cta-btn {
            border: 2px solid var(--accent); 
            padding: 12px 40px;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.5s;
            display: inline-block;
            border-radius: 50px; 
            font-family: 'Poppins', sans-serif;
        }

        .cta-btn:hover {
            background-color: var(--accent);
            color: #000;
            box-shadow: 0 10px 20px rgba(255, 222, 89, 0.4);
            transform: scale(1.05);
        }

        .footer {
            position: fixed;
            bottom: 20px;
            width: 100%;
            text-align: center;
            color: rgba(255, 255, 255, 0.4);
            font-size: 13px;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="logo">
            🖋️ <span>Stationery</span>Store
        </div>
        
        <div class="nav-container">
            <ul>
                <li class="active"><a href="#">Home</a></li>
                <li><a href="shopping.php">Shop</a></li>
                <li><a href="customerOrderStatus.php">Orders</a></li>
                <li><a href="contactus.php">Contact</a></li>
                
                <li class="profile-dropdown">
                    <div class="profile-trigger">
                        <div class="avatar">
                            <?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?>
                        </div>
                        <span class="user-name"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </div>
                    <div class="dropdown-content">
                        <div class="dropdown-header">
                            <p class="full-name"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
                            <p class="status-tag">Verified Customer</p>
                        </div>
                        <a href="userProfile.php">👤 View Profile</a>
                        <a href="customerOrderStatus.php">📦 My Orders</a>
                        <a href="userSettings.php">⚙️ Account Settings</a>
                        <a href="login.php" class="logout-link">🚪 Log Out</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>

    <div class="title">
        <h1>WELCOME TO OUR STORE</h1>
        <p class="welcome-msg">
            👋 Hello, <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        </p>
        <a href="shopping.php" class="cta-btn">Start Shopping →</a>
    </div>

    <div class="footer">
        &copy; 2026 Stationery Store 
    </div>
</body>
</html>