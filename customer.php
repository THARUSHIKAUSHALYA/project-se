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
			$technician = null;

			if ($row['status'] == 'accepted' && !empty($row['technician_id'])) {

				$sql2 = "SELECT name, phone, email, service_category, service_area
						 FROM users
						 WHERE id = ? AND role = 'technician'";

				$stmt2 = $conn->prepare($sql2);

				$stmt2->bind_param("i", $row['technician_id']);

				$stmt2->execute();

				$result2 = $stmt2->get_result();

				$technician = $result2->fetch_assoc();
			}
    ?>

        <div class="request-card">

            <h3>Request <?php echo $row['request_id']; ?></h3>

            <p>Service: <?php echo $row['service_category']; ?></p>

            <p>Problem: <?php echo $row['problem_description']; ?></p>

            <p>Location: <?php echo $row['location']; ?></p>

            <p>Status: <?php echo $row['status']; ?></p>
			
				<?php if ($row['status'] == 'accepted' && $technician) { ?>

					<div class="technician-details">

						<h3>Assigned Technician</h3>

						<p>
							Name:
							<?php echo htmlspecialchars($technician['name']); ?>
						</p>

						<p>
							Phone:
							<?php echo htmlspecialchars($technician['phone']); ?>
						</p>

						<p>
							Email:
							<?php echo htmlspecialchars($technician['email']); ?>
						</p>

						<p>
							Service:
							<?php echo htmlspecialchars($technician['service_category']); ?>
						</p>

						<p>
							Service Area:
							<?php echo htmlspecialchars($technician['service_area']); ?>
						</p>

					</div>

				<?php } ?>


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