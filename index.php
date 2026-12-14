<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stationery Store | Welcome</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --accent: #ffde59;
            --accent-hover: #e6c543;
            --dark-card: rgba(20, 20, 20, 0.85);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.85)), 
                        url('UserModule/Images/background3.jpg') no-repeat center center / cover;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #fff;
            padding: 20px;
        }

        .container {
            max-width: 850px;
            width: 100%;
            text-align: center;
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header h1 {
            font-size: 42px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .header h1 span {
            color: var(--accent);
            text-shadow: 0 0 15px rgba(255, 222, 89, 0.4);
        }

        .header p {
            color: rgba(255, 255, 255, 0.75);
            font-size: 17px;
            margin-bottom: 45px;
        }

        .portal-grid {
            display: flex;
            justify-content: center;
            margin-top: 25px;
        }

        .portal-grid .card {
            max-width: 420px;
            width: 100%;
        }

        .card {
            background: var(--dark-card);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 20px;
            padding: 40px 30px;
            text-decoration: none;
            color: #fff;
            transition: all 0.35s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--accent);
            transform: scaleX(0);
            transition: transform 0.35s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            border-color: var(--accent);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.5), 0 0 20px rgba(255, 222, 89, 0.2);
        }

        .card:hover::before {
            transform: scaleX(1);
        }

        .icon {
            font-size: 55px;
            margin-bottom: 20px;
        }

        .card h2 {
            font-size: 24px;
            margin-bottom: 12px;
            color: #fff;
        }

        .card p {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.65);
            line-height: 1.6;
            margin-bottom: 25px;
            flex-grow: 1;
        }

        .btn {
            background: var(--accent);
            color: #000;
            padding: 12px 28px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.3s ease;
            width: 80%;
            display: inline-block;
        }

        .card:hover .btn {
            background: #fff;
            color: #000;
            box-shadow: 0 5px 15px rgba(255, 255, 255, 0.3);
        }

        .footer {
            margin-top: 50px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>🖋️ <span>Stationery</span> Store</h1>
            
        </div>

        <div class="portal-grid">
            <a href="UserModule/login.php" class="card">
                <div class="icon">🛍️</div>
                <h2>Customer Store</h2>
                <p>Browse products, manage shopping cart, place orders, and track your purchase status.</p>
                <span class="btn">Customer Login →</span>
            </a>
        </div>

        <div class="footer">
            &copy; 2026 Stationery Store Management System &bull;
        </div>
    </div>

</body>
</html>
