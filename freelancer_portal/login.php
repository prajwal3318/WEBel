<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $user = $res->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user'] = $user;

    header("Location: index.php");
exit();

}

}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Login</h2>
<form method="post">
<input name="email" type="email" placeholder="Email">
<input name="password" type="password" placeholder="Password">
<button>Login</button>
</form>
</body>
</html>
