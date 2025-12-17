<?php
$conn = new mysqli("localhost", "root", "", "freelancer_portal");

if ($conn->connect_error) {
    die("Database connection failed");
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
