<!DOCTYPE html>
<html>
<head>
    <title>Freelancer Job Portal</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .box {
            background: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            width: 350px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        h1 {
            margin-bottom: 30px;
        }
        a {
            display: block;
            margin: 15px 0;
            padding: 12px;
            text-decoration: none;
            color: white;
            background: #007bff;
            border-radius: 6px;
        }
        a.register {
            background: #28a745;
        }
        a:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body>

<div class="box">
    <h1>Freelancer Job Portal</h1>
    <a href="login.php">Login</a>
    <a href="register.php" class="register">Register</a>
</div>

</body>
</html>
