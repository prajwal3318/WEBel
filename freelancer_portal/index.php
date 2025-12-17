<?php include 'db.php'; ?>

<?php
$where = "";
if (!empty($_GET['category'])) {
    $cat = $_GET['category'];
    $where = "WHERE category='$cat'";
}
$jobs = $conn->query("SELECT * FROM jobs $where");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
<script src="js/filter.js"></script>
</head>
<body>

<h1>Freelancer Job Portal</h1>

<a href="post_job.php">Post Job</a>
<a href="logout.php">Logout</a>
<?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'client') { ?>
    <a href="client_dashboard.php">Dashboard</a>
<?php } ?>


<select onchange="filterJobs(this.value)">
<option value="">All</option>
<option value="Web">Web</option>
<option value="Design">Design</option>
<option value="AI">AI</option>
</select>

<?php while($job = $jobs->fetch_assoc()) { ?>
<div class="job-card">
<h3><?= $job['title'] ?></h3>
<p><?= $job['description'] ?></p>
<p>Category: <?= $job['category'] ?></p>
<p>Budget: ₹<?= $job['budget'] ?></p>
<a href="apply.php?job_id=<?= $job['id'] ?>">Apply</a>
</div>
<?php } ?>

</body>
</html>
