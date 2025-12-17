<?php include 'db.php'; ?>

<?php
$job_id = $_GET['job_id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $conn->query("INSERT INTO applications (job_id,user_id,proposal)
                  VALUES ($job_id,".$_SESSION['user']['id'].",
                          '$_POST[proposal]')");
    header("Location: index.php");
}
?>

<form method="post">
<textarea name="proposal" placeholder="Your proposal"></textarea>
<button>Apply</button>
</form>
