<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.html");
    exit();
}

include 'db.php';

$customer_id = $_SESSION['user_id'];

$sql = "SELECT * FROM service_requests
        WHERE customer_id = ?
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();

$requests = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - SmartFix</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>My Bookings</h1>

    <?php
    if ($requests->num_rows > 0) {

        while ($row = $requests->fetch_assoc()) {
    ?>

        <div class="request-card">

            <h3>Request <?php echo $row['request_id']; ?></h3>

            <p>Service: <?php echo $row['service_category']; ?></p>

            <p>Problem: <?php echo $row['problem_description']; ?></p>

            <p>Location: <?php echo $row['location']; ?></p>

            <p>Status: <?php echo $row['status']; ?></p>

        </div>

    <?php
        }

    } else {
        echo "<p>You have no service requests.</p>";
    }
    ?>

    <a href="customer-dashboard.html">Back to Dashboard</a>

</body>
</html>