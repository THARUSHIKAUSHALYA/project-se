<?php

session_start();

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'technician'
) {
    session_unset();
    session_destroy();

    header("Location: login.html");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $request_id = $_POST['request_id'];
    $action = $_POST['action'];

    if ($action == "accept") {
        $status = "accepted";
    } else {
        $status = "rejected";
    }

    $sql = "UPDATE service_requests
            SET status = ?, technician_id = ?
            WHERE request_id = ?
            AND status = 'pending'
            AND technician_id IS NULL";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $status, $user_id, $request_id);
    $stmt->execute();

    header("Location: tecnician_dashboad.php");
    exit();
}

$sql = "SELECT * FROM users WHERE id = ? AND role = 'technician'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

$technician = $result->fetch_assoc();


 // Get Customer Service Requests

$sql = "SELECT service_requests.*, users.name AS customer_name
        FROM service_requests
        JOIN users
        ON service_requests.customer_id = users.id
        WHERE service_requests.service_category = ?
        AND service_requests.service_area = ?
        AND service_requests.status = 'pending'
        AND service_requests.technician_id IS NULL";

$stmt2 = $conn->prepare($sql);

$stmt2->bind_param(
    "ss",
    $technician['service_category'],
    $technician['service_area']
);

$stmt2->execute();

$requests = $stmt2->get_result();



$stmt2 = $conn->prepare($sql);


$stmt2->bind_param(
    "ss",
    $technician['service_category'],
    $technician['service_area']
);


$stmt2->execute();

$requests = $stmt2->get_result();

?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Technician Dashboard - SmartFix</title>

    <link rel="stylesheet" href="style.css">
	<!-- Leaflet Map CSS -->
	<link rel="stylesheet"
		  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

	<!-- Leaflet Map JavaScript -->
	<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>

<body class="technician-dashboard">
	<a href="logout.php" class="logout-btn">Logout</a>


    <h1>Technician Dashboard</h1>
    <p>Welcome to SmartFix!</p>

    <!-- Technician Profile -->
    <div class="tech-profile">
        <h2>My Profile</h2>
        <p>Name: <?php echo $technician['name']; ?></p>
		<p>Service Category: <?php echo $technician['service_category']; ?></p>
		<p>Service Area: <?php echo $technician['service_area']; ?></p>
		<p>Verification Status: <?php echo $technician['verification_status']; ?></p>
    </div>

    <!-- Service Requests -->
    <h2>Customer Service Requests</h2>

    <?php

if ($requests->num_rows > 0) {

    while ($row = $requests->fetch_assoc()) {

?>

    <div class="request-card">

        <h3>Request <?php echo $row['request_id']; ?></h3>

        <p><strong>Customer:</strong>
            <?php echo $row['customer_name']; ?>
        </p>

        <p><strong>Service:</strong>
            <?php echo $row['service_category']; ?>
        </p>

        <p><strong>Problem:</strong>
            <?php echo $row['problem_description']; ?>
        </p>

        <p><strong>Location:</strong>
            <?php echo $row['location']; ?>
        </p>
		
		<p><strong>Service Area:</strong>
			<?php echo $row['service_area']; ?>
		</p>

		<p><strong>Exact Address:</strong>
			<?php echo $row['exact_address']; ?>
		</p>
		
		<p><strong>Customer Location on Map:</strong></p>

		<div class="customer-map"
			 id="map-<?php echo $row['request_id']; ?>"
			 data-location="<?php echo htmlspecialchars($row['location']); ?>">
		</div>

        <p><strong>Status:</strong>
            <?php echo $row['status']; ?>
        </p>

        <form method="POST" action="">

    <input type="hidden" name="request_id"
           value="<?php echo $row['request_id']; ?>">

    <button type="submit" name="action"
            value="accept" class="accept-btn">
        Accept
    </button>

    <button type="submit" name="action"
            value="reject" class="reject-btn">
        Reject
    </button>

</form>

    </div>

<?php

    }

} else {

    echo "<p>No pending service requests.</p>";

}

?>

    <script src="script.js"></script>
	
	
<script>

</script>


</body>
</html>
