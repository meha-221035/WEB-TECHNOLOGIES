<?php require 'config.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Support</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial;
            background: linear-gradient(135deg, #f1c8c8, #dd0a0a);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            width: 350px;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        h1 {
            margin-top: 5px;
        }

        .btn {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        .google {
            background: #db4437;
            color: white;
        }

        .github {
            background: #24292e;
            color: white;
        }

        .btn:hover {
            transform: scale(1.05);
        }

        .watermark {
            position: fixed;
            bottom: 10px;
            right: 15px;
            opacity: 0.15;
            font-size: 22px;
            font-weight: bold;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="logo">SHAIKHACK</div>
    <h1>Customer Support</h1>
    <p>Please login to continue</p>

    <a href="<?php echo $loginURL; ?>">
        <button class="btn google">Login with Google</button>
    </a>

    <a href="github_login.php">
        <button class="btn github">Login with GitHub</button>
    </a>
</div>

<div class="watermark">
    shaik mehanaz
</div>

</body>
</html>
