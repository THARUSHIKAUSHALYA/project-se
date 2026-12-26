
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

    $request_id = (int)$_POST['request_id'];
    $action = $_POST['action'];

    if ($action == "submit_price") {

        $price = filter_var($_POST['price'], FILTER_VALIDATE_FLOAT);

        if ($price === false || $price <= 0) {
            exit("Please enter a valid price.");
        }

        $status = "price_pending";

        $sql = "UPDATE service_requests
                SET price = ?, status = ?, technician_id = ?
                WHERE request_id = ?
                AND status = 'pending'
                AND technician_id IS NULL";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("dsii", $price, $status, $user_id, $request_id);

    } elseif ($action == "reject") {

        $status = "rejected";

        $sql = "UPDATE service_requests
                SET status = ?, technician_id = ?
                WHERE request_id = ?
                AND status = 'pending'
                AND technician_id IS NULL";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $status, $user_id, $request_id);

    } elseif ($action == "complete") {

        $status = "completed";

        $sql = "UPDATE service_requests
                SET status = ?
                WHERE request_id = ?
                AND technician_id = ?
                AND status = 'accepted'";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sii", $status, $request_id, $user_id);

    } else {
        exit("Invalid action");
    }

    $stmt->execute();

    header("Location: tecnician_dashboad.php");
    exit();
}


// Get Technician Details

$sql = "SELECT * FROM users
        WHERE id = ? AND role = 'technician'";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$technician = $result->fetch_assoc();


// Get Pending Customer Requests

$sql = "SELECT service_requests.*, users.name AS customer_name
        FROM service_requests
        JOIN users ON service_requests.customer_id = users.id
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


// Get Accepted Service Requests

$sql_accepted = "SELECT service_requests.*, users.name AS customer_name
                 FROM service_requests
                 JOIN users ON service_requests.customer_id = users.id
                 WHERE service_requests.technician_id = ?
                 AND service_requests.status = 'accepted'";

$stmt3 = $conn->prepare($sql_accepted);
$stmt3->bind_param("i", $user_id);
$stmt3->execute();

$accepted_requests = $stmt3->get_result();

?>



<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Technician Dashboard - SmartFix</title>

   <link rel="stylesheet" href="style.css?v=3">
	<!-- Leaflet Map CSS -->
	<link rel="stylesheet"
		  href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

	<!-- Leaflet Map JavaScript -->
	<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>

<body class="technician-dashboard">

<nav class="navbar">

    <div class="logo">SmartFix</div>

    <div class="nav-links">
        <a href="index.html">Home</a>
        <a href="tecnician_dashboad.php">Dashboard</a>
    </div>

    <div class="profile-area">
        <details class="profile-dropdown">

            <summary class="profile-button">
                <span class="profile-icon">👤</span>

                <span class="profile-name">
                    <?php echo htmlspecialchars($technician['name']); ?>
                </span>

                <span>⌄</span>
            </summary>

            <div class="profile-menu">

                <p class="profile-welcome">
                    <?php echo htmlspecialchars($technician['name']); ?>
                </p>

                <p class="profile-role">Technician Account</p>

                <hr>

                <a href="logout.php" class="profile-logout">
                    Logout
                </a>

            </div>

        </details>
    </div>

</nav>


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

	<!-- Accepted Service Requests -->

	<h2>My Accepted Requests</h2>

	<?php

	if ($accepted_requests->num_rows > 0) {

		while ($row = $accepted_requests->fetch_assoc()) {

	?>

	<div class="request-card">

		<h3>Request <?php echo $row['request_id']; ?></h3>

		<p><strong>Customer:</strong>
			<?php echo htmlspecialchars($row['customer_name']); ?>
		</p>

		<p><strong>Service:</strong>
			<?php echo htmlspecialchars($row['service_category']); ?>
		</p>

		<p><strong>Problem:</strong>
			<?php echo htmlspecialchars($row['problem_description']); ?>
		</p>

		<p><strong>Service Area:</strong>
			<?php echo htmlspecialchars($row['service_area']); ?>
		</p>

		<p><strong>Exact Address:</strong>
			<?php echo htmlspecialchars($row['exact_address']); ?>
		</p>

		<p><strong>Price:</strong> Rs. <?php echo number_format($row['price'], 2); ?></p>

		<p><strong>Status:</strong> Accepted</p>

		<form method="POST" action="">

			<input type="hidden" name="request_id"
				   value="<?php echo $row['request_id']; ?>">

			<button type="submit" name="action"
					value="complete" class="accept-btn">
				Mark as Completed
			</button>

		</form>

	</div>

	<?php

		}

	} else {

		echo "<p>No accepted service requests.</p>";

	}

	?>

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

    <label>Enter Your Service Price (Rs.)</label>

    <input type="number"
           name="price"
           min="1"
           step="0.01"
           placeholder="Enter price"
           required>

    <button type="submit"
            name="action"
            value="submit_price"
            class="accept-btn">
        Submit Price & Accept
    </button>

    <button type="submit"
            name="action"
            value="reject"
            class="reject-btn">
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
