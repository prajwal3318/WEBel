<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $conn->query("INSERT INTO users (name,email,password,role)
                  VALUES ('$name','$email','$password','$role')");

    // 🔥 REDIRECT IMMEDIATELY
    header("Location: login.php");
    exit(); // VERY IMPORTANT
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST">
    <input name="name" placeholder="Name" required>
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <select name="role">
        <option value="client">Client</option>
        <option value="freelancer">Freelancer</option>
    </select>
    <button type="submit">Register</button>
</form>

</body>
</html>
