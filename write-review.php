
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

$sql = "SELECT sr.*, u.name AS technician_name
        FROM service_requests sr
        JOIN users u ON sr.technician_id = u.id
        LEFT JOIN reviews r ON sr.request_id = r.request_id
        WHERE sr.customer_id = ?
        AND sr.status = 'completed'
        AND r.review_id IS NULL";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $customer_id);
$stmt->execute();

$requests = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Write a Review - SmartFix</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Write a Review</h1>

		<a href="customer-dashboard.php" class="back-dashboard">
			← Back to Dashboard
		</a>

<?php if ($requests->num_rows > 0) { ?>

    <?php while ($row = $requests->fetch_assoc()) { ?>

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

            <form action="submit_review.php" method="POST">

                <input type="hidden" name="request_id"
                       value="<?php echo $row['request_id']; ?>">

                <label>Rating (1–5 Stars)</label>

                <select name="rating" required>
                    <option value="">Select Rating</option>
                    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                    <option value="4">⭐⭐⭐⭐ Good</option>
                    <option value="3">⭐⭐⭐ Average</option>
                    <option value="2">⭐⭐ Poor</option>
                    <option value="1">⭐ Very Poor</option>
                </select>

                <label>Comment</label>

                <textarea name="comment"
				  placeholder="Write your experience..."
				  rows="6"
				  class="review-comment"
				  required></textarea>

                <button type="submit" class="dashboard-button">
                    Submit Review
                </button>

            </form>

        </div>

    <?php } ?>

<?php } else { ?>

    <p>No services available for review.</p>

<?php } ?>

</body>
</html>
