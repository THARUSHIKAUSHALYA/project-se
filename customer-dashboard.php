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

$user_id = $_SESSION['user_id'];

$sql = "SELECT name FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$customer_name = $user['name'];
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SmartFix - Customer Dashboard</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

   

	<!-- Navigation Bar -->

	<nav class="navbar">

		<div class="logo">
			SmartFix
		</div>

		<div class="nav-links">

			<a href="index.html">Home</a>

			<a href="customer-dashboard.php">Dashboard</a>

			<a href="find-technician.php">Find Technician</a>

		</div>

		<!-- Customer Profile -->

		<div class="profile-area">

			<details class="profile-dropdown">

				<summary class="profile-button">

					<span class="profile-icon">
						👤
					</span>

					<span class="profile-name">
						<?php echo htmlspecialchars($customer_name); ?>
					</span>

					<span>⌄</span>

				</summary>

				<div class="profile-menu">

					<p class="profile-welcome">
						<?php echo htmlspecialchars($customer_name); ?>
					</p>

					<p class="profile-role">
						Customer Account
					</p>

					<hr>

					<a href="logout.php" class="profile-logout">
						Logout
					</a>

				</div>

			</details>

		</div>

	</nav>



    <!-- Dashboard Header -->
    <section class="dashboard">

        <div class="dashboard-header">

            <h1>Welcome to SmartFix 👋</h1>

            <p>
                Find trusted technicians and manage your home repair services.
            </p>

        </div>


        <!-- Dashboard Cards -->
        <div class="dashboard-cards">

            <!-- Find Technician -->
            <div class="dashboard-card">

                <div class="dashboard-icon">
                    🔧
                </div>

                <h2>Find a Technician</h2>

                <p>
                    Find verified technicians for your home repair problem.
                </p>

                <a href="find-technician.php" class="dashboard-button">
                    Find Technician
                </a>

            </div>


            <!-- My Bookings -->
            <div class="dashboard-card">

                <div class="dashboard-icon">
                    📅
                </div>

                <h2>My Bookings</h2>

                <p>
                    View and manage your current service bookings.
                </p>

                <a href="customer.php" class="dashboard-button">
					View Bookings
				</a>

            </div>


            <!-- Service History -->
            <div class="dashboard-card">

                <div class="dashboard-icon">
                    📋
                </div>

                <h2>Service History</h2>

                <p>
                    View your previous repair and service details.
                </p>

				<a href="service-history.php" class="dashboard-button">
					View History
				</a>

            </div>


            <!-- Reviews -->
            <div class="dashboard-card">

                <div class="dashboard-icon">
                    ⭐
                </div>

                <h2>My Reviews</h2>

                <p>
                    View and manage your technician reviews.
                </p>

				<a href="my-reviews.php" class="dashboard-button">
					View Reviews
				</a>

				<a href="write-review.php" class="dashboard-button">
					Write a Review
				</a>

            </div>

        </div>


        <!-- Emergency Service -->
        <div class="emergency-box">

            <h2>🚨 Need an Emergency Technician?</h2>

            <p>
                Get quick help for urgent home repair problems.
            </p>

            <button onclick="emergencyRequest()">
                Request Emergency Service
            </button>

        </div>

    </section>


    <!-- Footer -->
    <footer>

        <p>© 2026 SmartFix. All Rights Reserved.</p>

    </footer>


    <script src="script.js"></script>

</body>

</html>