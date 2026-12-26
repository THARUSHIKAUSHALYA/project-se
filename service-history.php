
<?php
session_start();

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'customer'
) {
    header("Location: login.html");
    exit();
}

include 'db.php';

$customer_id = $_SESSION['user_id'];

$sql = "SELECT service_requests.*, 
               users.name AS technician_name
        FROM service_requests
        LEFT JOIN users
        ON service_requests.technician_id = users.id
        WHERE service_requests.customer_id = ?
        AND service_requests.status = 'completed'
        ORDER BY service_requests.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();

$history = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service History - SmartFix</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>My Service History</h1>

	<a href="customer-dashboard.php" class="back-dashboard">
		← Back to Dashboard
	</a>

    <?php if ($history->num_rows > 0) { ?>

        <?php while ($row = $history->fetch_assoc()) { ?>

            <div class="request-card">

                <h2>Request <?php echo $row['request_id']; ?></h2>

                <p><strong>Service:</strong>
                    <?php echo htmlspecialchars($row['service_category']); ?>
                </p>

                <p><strong>Problem:</strong>
                    <?php echo htmlspecialchars($row['problem_description']); ?>
                </p>

                <p><strong>Technician:</strong>
                    <?php echo htmlspecialchars($row['technician_name'] ?? 'N/A'); ?>
                </p>

                <p><strong>Service Area:</strong>
                    <?php echo htmlspecialchars($row['service_area'] ?? 'N/A'); ?>
                </p>

                <p><strong>Exact Address:</strong>
                    <?php echo htmlspecialchars($row['exact_address'] ?? 'N/A'); ?>
                </p>

                <p><strong>Date:</strong>
                    <?php echo htmlspecialchars($row['created_at']); ?>
                </p>

                <p><strong>Status:</strong> Completed</p>

            </div>

        <?php } ?>

    <?php } else { ?>

        <p>No completed services found.</p>

    <?php } ?>

</body>
</html>
