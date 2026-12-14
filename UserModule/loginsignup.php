<?php
require_once "dbconnection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = mysqli_real_escape_string($con, $_POST['email']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']); 
    $phone_no = mysqli_real_escape_string($con, $_POST['number']);

    
    $sql = "SELECT * FROM userinfo WHERE email='$email'";
    $res = mysqli_query($con, $sql);
    if (mysqli_num_rows($res) > 0) {
        echo "<script>alert('There is an existing account with this email!'); window.location='signUp.php';</script>";
        exit();
    }

   
    $sql = "SELECT * FROM userinfo WHERE username='$username'";
    $res = mysqli_query($con, $sql);
    if (mysqli_num_rows($res) > 0) {
        echo "<script>alert('Username already taken!'); window.location='signUp.php';</script>";
        exit();
    }

   
    $sql = "INSERT INTO userinfo(username, email, password, phone_no) 
            VALUES ('$username', '$email', '$password', '$phone_no')";
    if (mysqli_query($con, $sql)) {
       
        header("Location: login.php");
        exit();
    } else {
        echo "<script>alert('Error creating account!'); window.location='signUp.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Signup Form</title>
    <style>
        *{margin: 0; padding: 0; font-family: Times New Roman;}
        body{
            background-image:linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.8)), url(Images/background.jpg);
            height: 100vh;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
        }
        .header{background-color: black; padding: 10px; height: 45px;}
        .header p{color:white;font-size: 30px; float: left;margin-left: 50px;}
        ul{float: right;list-style-type: none;margin-top: 25px;}
        ul li{display: inline-block;}
        ul li a{text-decoration: none;color: #fff;padding: 5px 20px;border: 1px solid #fff;transition: 0.6s ease;}
        ul li a:hover, ul li.active a{background-color: #fff;color: #000;}
        .title{text-align: center;margin-top: 50px;}
        .title h1{color:#fff;}
        form{
            border: 3px solid #f1f1f1;
            margin: 20px auto;
            width: 350px;
            background: rgba(255,255,255,0.1);
            padding: 20px;
            color:white;
        }
        label{font-size: 18px; display: block; margin-top: 10px;}
        input[type=text],input[type=email],input[type=password],input[type=tel]{
            width: 100%;padding: 12px 20px;margin: 8px 0;
            border: 1px solid #ccc; box-sizing: border-box;
        }
        input[type=submit]{
            background-color: #4CAF50; color: white;
            padding: 14px 20px; margin: 8px 0;
            border: none; cursor: pointer; width: 100%;
        }
        .imgcontainer{text-align: center; margin: 24px 0;}
        img.avatar{width: 40%; border-radius: 50%;}
        .container{padding: 18px;}
        a{text-decoration: none; color: #00f;}
    </style>
</head>
<body>
    <div class="header">
        <p>Stationery Store</p>
        <ul>
            <li class="active"><a href="#">Home Page</a></li>
            <li><a href="contactus.html">Contact Us</a></li>
        </ul>
    </div>

    <div class="title">
        <h1>Signup Form</h1>
    </div>

    <form method="post" action="">
        <div class="imgcontainer">
            <img src="Images/avatar.png" alt="Avatar" class="avatar">
        </div>
        <div class="container">
            <label>Username</label>
            <input type="text" name="username" placeholder="Enter Username" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter Password" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter Email" required>

            <label>Phone No</label>
            <input type="tel" name="number" placeholder="Enter Phone No" pattern="[0-9]{10}" required>

            <input type="submit" name="submit" value="Sign Up">
        </div>
        <div class="container" style="background-color:#f1f1f1; color:black;">
            Already have an Account? <a href="login.php">Log In</a>
        </div>
    </form>
</body>
</html>
