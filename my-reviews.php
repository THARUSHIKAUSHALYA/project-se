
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

$sql = "SELECT reviews.*, service_requests.service_category,
               users.name AS technician_name
        FROM reviews
        JOIN service_requests
        ON reviews.request_id = service_requests.request_id
        JOIN users
        ON reviews.technician_id = users.id
        WHERE reviews.customer_id = ?
        ORDER BY reviews.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();

$reviews = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reviews - SmartFix</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
		<a href="customer-dashboard.php" class="back-dashboard">
			← Back to Dashboard
		</a>

<h1>My Reviews</h1>



<?php if ($reviews->num_rows > 0) { ?>

    <?php while ($row = $reviews->fetch_assoc()) { ?>

        <div class="request-card">

            <h2>Request <?php echo $row['request_id']; ?></h2>

            <p>
                <strong>Service:</strong>
                <?php echo htmlspecialchars($row['service_category']); ?>
            </p>

            <p>
                <strong>Technician:</strong>
                <?php echo htmlspecialchars($row['technician_name']); ?>
            </p>

            <p>
                <strong>Rating:</strong>
                <?php echo $row['rating']; ?>/5
            </p>

            <p>
                <strong>Comment:</strong>
                <?php echo htmlspecialchars($row['comment'] ?? 'No comment'); ?>
            </p>

            <p>
                <strong>Date:</strong>
                <?php echo htmlspecialchars($row['created_at']); ?>
            </p>

        </div>

    <?php } ?>

<?php } else { ?>

    <p>You have not submitted any reviews yet.</p>

<?php } ?>

</body>
</html>
