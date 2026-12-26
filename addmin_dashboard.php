

<?php
session_start();

// Check Admin Login
if (!isset($_SESSION['user_id']) ||
    $_SESSION['role'] !== 'admin') {

    header("Location: login.html");
    exit();
}

include 'db.php';

$user_id = $_SESSION['user_id'];

$sql_admin = "SELECT name FROM users WHERE id = ? AND role = 'admin'";

$stmt_admin = $conn->prepare($sql_admin);
$stmt_admin->bind_param("i", $user_id);
$stmt_admin->execute();

$admin_result = $stmt_admin->get_result();
$admin = $admin_result->fetch_assoc();

if (isset($_POST['action']) &&
    in_array($_POST['action'], ['verify', 'reject'])) {

    $id = $_POST['technician_id'];
    $action = $_POST['action'];

    if ($action == "verify") {
        $status = "verified";
    } else {
        $status = "rejected";
    }

    $sql = "UPDATE users
            SET verification_status = ?
            WHERE id = ? AND role = 'technician'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        header("Location: addmin_dashboard.php");
        exit();
    }
}

// Get pending technicians
$sql = "SELECT * FROM users
        WHERE role = 'technician'
        AND verification_status = 'pending'";

$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - SmartFix</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="admin-dashboard">

<nav class="navbar">

    <div class="logo">SmartFix</div>

    <div class="nav-links">
        <a href="index.html">Home</a>
        <a href="addmin_dashboard.php">Dashboard</a>
    </div>

    <div class="profile-area">
        <details class="profile-dropdown">

            <summary class="profile-button">
                <span class="profile-icon">👤</span>

                <span class="profile-name">
                    <?php echo htmlspecialchars($admin['name']); ?>
                </span>

                <span>⌄</span>
            </summary>

            <div class="profile-menu">

                <p class="profile-welcome">
                    <?php echo htmlspecialchars($admin['name']); ?>
                </p>

                <p class="profile-role">Admin Account</p>

                <hr>

                <a href="logout.php" class="profile-logout">
                    Logout
                </a>

            </div>

        </details>
    </div>

</nav>

    <h1>Admin Dashboard</h1>
    <p>Welcome to SmartFix Admin Panel!</p>

    <!-- Technician Management -->
    <h2>Technician Verification</h2>
	
		<?php

	if ($result->num_rows > 0) {

		while ($technician = $result->fetch_assoc()) {

	?>

		<div class="admin-card">

			<h3><?php echo $technician['name']; ?></h3>

			<p><strong>Email:</strong>
				<?php echo $technician['email']; ?></p>

			<p><strong>Phone:</strong>
				<?php echo $technician['phone']; ?></p>

			<p><strong>Service Category:</strong>
				<?php echo $technician['service_category']; ?></p>

			<p><strong>Service Area:</strong>
				<?php echo $technician['service_area']; ?></p>

			<p><strong>Status:</strong> Pending</p>
			<form method="POST">

    <input type="hidden" name="technician_id"
           value="<?php echo $technician['id']; ?>">

    <button type="submit" name="action" value="verify"
            class="verify-btn">
        Verify
    </button>

    <button type="submit" name="action" value="reject"
            class="reject-btn">
        Reject
    </button>

</form>

		</div>

	<?php
		}

	} else {

		echo "<p>No pending technicians.</p>";

	}

	?>

   
    <script src="script.js"></script>

</body>
</html>
