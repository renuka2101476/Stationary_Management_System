<?php
session_start();
require_once "dbconnection.php";

$message_sent = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($con, trim($_POST['name']));
    $email = mysqli_real_escape_string($con, trim($_POST['email']));
    $phone = mysqli_real_escape_string($con, trim($_POST['phone']));
    $suggestion = mysqli_real_escape_string($con, trim($_POST['suggestion']));

    if (strlen($name) < 3) {
        echo "<script>alert('Name must be at least 3 characters');</script>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format');</script>";
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        echo "<script>alert('Phone must be exactly 10 digits');</script>";
    } else {
        $sql = "INSERT INTO contactus (name, email, phone, suggestion) VALUES ('$name', '$email', '$phone', '$suggestion')";
        
        if (mysqli_query($con, $sql)) {
            echo "<script>alert('✅ Thank you! Your message has been sent.'); window.location.href='Dashboard.php';</script>";
        } else {
            echo "<script>alert('❌ Error: Could not submit. Please try again.');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Stationery Store</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --accent: #ffde59; --dark: #1a1a1a; }
        
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: "Times New Roman", Times, serif; }
        
        body { 
            background: #f8f9fa; 
            color: #2d3436;
            min-height: 100vh;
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
        .header .logo { 
            color: white; 
            font-size: 26px; 
            font-family: "Times New Roman", Times, serif; 
            font-weight: bold; 
        }
        .header .logo span { color: var(--accent); }

        .nav-links { list-style: none; display: flex; gap: 20px; }
        .nav-links a { 
            color: white; 
            text-decoration: none; 
            font-size: 19px; 
            padding: 8px 15px;
            border: 1px solid transparent;
            transition: 0.3s;
        }
        .nav-links a:hover { border-color: var(--accent); color: var(--accent); }
        .nav-links .active a { background: var(--accent); color: black; border-radius: 5px; }

        .main-container {
            max-width: 600px;
            margin: 60px auto;
            padding: 0 20px;
        }

        .card { 
            background: white; 
            border-radius: 20px; 
            padding: 40px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.05); 
            text-align: center; /* Ensures the wrapper for H2 respects centering */
        }

        h2 { 
            display: block;
            margin: 0 auto 25px auto; 
            font-size: 28px;
            border-bottom: 3px solid var(--accent); 
            width: fit-content; 
            padding-bottom: 5px;
        }

        .form-group { margin-bottom: 20px; text-align: left; } /* Keep labels aligned left */
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #636e72; }
        
        input, textarea { 
            width: 100%; 
            padding: 12px 15px; 
            border: 2px solid #f1f2f6; 
            border-radius: 10px; 
            font-size: 14px; 
            outline: none;
            transition: 0.3s;
        }
        
        input:focus, textarea:focus { border-color: var(--accent); }
        textarea { height: 120px; resize: none; }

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
        }
        .submit-btn:hover { background: var(--accent); color: black; }

        .footer {
            text-align: center;
            padding: 40px 0;
            color: #b2bec3;
            font-size: 13px;
        }
    </style>
</head>
<body>

<nav class="header">
    <div class="logo">🖋️ <span>Stationery</span>Store</div>
    <ul class="nav-links">
        <li><a href="Dashboard.php">Home</a></li>
        <li class="active"><a href="#">Contact</a></li>
    </ul>
</nav>

<div class="main-container">
    <div class="card">
        <h2>Get in Touch</h2>
      
        <form method="POST" onsubmit="return validateForm()">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" id="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" id="email" placeholder="email@example.com" required>
            </div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" id="phone" placeholder="10-digit mobile number" required>
            </div>

            <div class="form-group">
                <label>Message / Suggestion</label>
                <textarea name="suggestion" id="suggestion" placeholder="How can we help you?" required></textarea>
            </div>

            <button type="submit" class="submit-btn">Send Message</button>
        </form>
    </div>
</div>

<div class="footer">
    &copy; 2026 Stationery Store
</div>

<script>
function validateForm() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let suggestion = document.getElementById("suggestion").value.trim();

    if (name.length < 3) {
        alert("Name must be at least 3 characters");
        return false;
    }

    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        alert("Please enter a valid email address");
        return false;
    }

    let phonePattern = /^[0-9]{10}$/;
    if (!phone.match(phonePattern)) {
        alert("Phone number must be exactly 10 digits");
        return false;
    }

    if (suggestion.length < 5) {
        alert("Message is too short");
        return false;
    }

    return true;
}
</script>

</body>
</html>