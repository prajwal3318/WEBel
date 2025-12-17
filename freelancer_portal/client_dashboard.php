<?php
session_start();
require 'db.php';

// Allow only logged-in clients
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'client') {
    header("Location: login.php");
    exit();
}

$client_id = $_SESSION['user']['id'];

// Fetch proposals received by client
$stmt = $conn->prepare("
    SELECT 
        jobs.title AS job_title,
        jobs.budget,
        applications.proposal,
        applications.applied_at,
        users.name AS freelancer_name,
        users.email AS freelancer_email
    FROM applications
    JOIN jobs ON applications.job_id = jobs.id
    JOIN users ON applications.user_id = users.id
    WHERE jobs.posted_by = ?
    ORDER BY applications.applied_at DESC
");

$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Client Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 20px;
        }
        h2 {
            margin-bottom: 20px;
        }
        .proposal-card {
            background: #fff;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        .proposal-card h3 {
            margin: 0;
            color: #333;
        }
        .meta {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }
        .proposal-text {
            background: #f9f9f9;
            padding: 10px;
            border-left: 4px solid #007bff;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            color: #007bff;
        }
    </style>
</head>
<body>

<h2>📩 Job Proposals Received</h2>

<?php if ($result->num_rows > 0) { ?>
    <?php while ($row = $result->fetch_assoc()) { ?>
        <div class="proposal-card">
            <h3><?= htmlspecialchars($row['job_title']) ?></h3>
            <div class="meta">
                <strong>Budget:</strong> ₹<?= htmlspecialchars($row['budget']) ?><br>
                <strong>Freelancer:</strong> <?= htmlspecialchars($row['freelancer_name']) ?> 
                (<?= htmlspecialchars($row['freelancer_email']) ?>)<br>
                <strong>Applied on:</strong> <?= htmlspecialchars($row['applied_at']) ?>
            </div>
            <div class="proposal-text">
                <?= nl2br(htmlspecialchars($row['proposal'])) ?>
            </div>
        </div>
    <?php } ?>
<?php } else { ?>
    <p>No job proposals received yet.</p>
<?php } ?>

<a href="index.php">⬅ Back to Home</a>

</body>
</html>
