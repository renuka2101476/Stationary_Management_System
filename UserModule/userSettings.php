<?php
session_start();
require_once "dbconnection.php";


if (!isset($_SESSION['username'])) {
    echo "<script>alert('Please login first.'); window.location.href='login.php';</script>";
    exit();
}

$username = $_SESSION['username'];

if (isset($_POST['submit'])) {
    $current = $_POST['cpsw'];
    $new = $_POST['psw'];
    $retype = $_POST['rpsw'];

    if ($new !== $retype) {
        echo "<script>alert('The new passwords do not match.'); window.location='userSettings.php';</script>";
        exit();
    }

    $stmt = $con->prepare("SELECT * FROM userinfo WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $current);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $update = $con->prepare("UPDATE userinfo SET password = ? WHERE username = ?");
        $update->bind_param("ss", $new, $username);
        if ($update->execute()) {
            echo "<script>alert('✅ Password changed successfully.'); window.location='userSettings.php';</script>";
        } else {
            echo "<script>alert('❌ Error updating password.'); window.location='userSettings.php';</script>";
        }
    } else {
        echo "<script>alert('❌ Current password is incorrect.'); window.location='userSettings.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Settings | Stationery Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --accent: #ffde59; --dark: #1a1a1a; }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Times New Roman", Times, serif; }
        
        body { 
            background: #f8f9fa; 
            color: #2d3436;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header { 
            background: black; 
            padding: 0 5%; 
            height: 80px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            position: sticky; 
            top: 0; 
            z-index: 1000; 
        }
        .header .logo { color: white; font-size: 26px; font-weight: bold; }
        .header .logo span { color: var(--accent); }

        .nav-links { list-style: none; display: flex; gap: 20px; }
        .nav-links a { color: white; text-decoration: none; font-size: 18px; padding: 8px 15px; transition: 0.3s; }
        .nav-links a:hover { color: var(--accent); }
        .nav-links .active a { background: var(--accent); color: black; border-radius: 5px; }

        .main-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 20px;
        }

        .card { 
            background: white; 
            border-radius: 20px; 
            padding: 40px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
            width: 100%;
            max-width: 450px;
            text-align: center;
        }

        .avatar { 
            width: 80px; 
            height: 80px;
            border-radius: 50%; 
            margin-bottom: 10px;
            border: 3px solid var(--accent);
        }

        h2 { 
            display: block;
            margin: 0 auto 20px auto; 
            font-size: 24px;
            border-bottom: 3px solid var(--accent); 
            width: fit-content; 
            padding-bottom: 5px;
        }

        .welcome-text {
            color: #636e72;
            margin-bottom: 30px;
            font-size: 16px;
        }

        .form-group { margin-bottom: 20px; text-align: left; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #636e72; }
        
        input { 
            width: 100%; 
            padding: 12px 15px; 
            border: 2px solid #f1f2f6; 
            border-radius: 10px; 
            font-size: 14px; 
            outline: none;
            transition: 0.3s;
        }
        input:focus { border-color: var(--accent); }

        .submit-btn { 
            background: black; 
            color: white; 
            width: 100%; 
            padding: 15px; 
            border: none; 
            border-radius: 12px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: 0.3s; 
            font-size: 16px;
            margin-top: 10px;
        }
        .submit-btn:hover { background: var(--accent); color: black; }

        .footer { text-align: center; padding: 20px 0; color: #b2bec3; font-size: 13px; }
    </style>
</head>
<body>

<nav class="header">
    <div class="logo">🖋️ <span>Stationery</span>Store</div>
    <ul class="nav-links">
        <li><a href="Dashboard.php">Home</a></li>
        <li class="active"><a href="#">Settings</a></li>
        <li><a href="contactUs.php">Contact</a></li>
    </ul>
</nav>

<div class="main-container">
    <div class="card">
        <img src="Images/avatar.png" alt="User" class="avatar">
        <h2>Change Password</h2>
        <p class="welcome-text">Hi, <strong><?php echo htmlspecialchars($username); ?></strong></p>
      
        <form method="POST">
            <div class="form-group">
                <label>Current Password</label>
                <input type="password" name="cpsw" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>New Password</label>
                <input type="password" name="psw" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="rpsw" placeholder="••••••••" required>
            </div>

            <button type="submit" name="submit" class="submit-btn">Update Password</button>
        </form>
    </div>
</div>

<div class="footer">
    &copy; 2026 Stationery Store 
</div>

</body>
</html>