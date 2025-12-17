<?php include 'db.php'; ?>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn->query("INSERT INTO jobs (title,description,category,budget,posted_by)
                  VALUES ('$_POST[title]','$_POST[description]',
                          '$_POST[category]','$_POST[budget]',
                          ".$_SESSION['user']['id'].")");
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<h2>Post Job</h2>
<form method="post">
<input name="title" placeholder="Job Title">
<textarea name="description"></textarea>
<input name="category" placeholder="Category">
<input name="budget" placeholder="Budget">
<button>Post</button>
</form>
</body>
</html>
