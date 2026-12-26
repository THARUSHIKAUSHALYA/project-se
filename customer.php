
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


// Customer Accept or Reject Price

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $request_id = (int)$_POST['request_id'];
    $action = $_POST['action'];

    if ($action == "accept_price") {

        $status = "accepted";

        $sql = "UPDATE service_requests
                SET status = ?
                WHERE request_id = ?
                AND customer_id = ?
                AND status = 'price_pending'
                AND technician_id IS NOT NULL";

    } elseif ($action == "reject_price") {

        $status = "rejected";

        $sql = "UPDATE service_requests
                SET status = ?
                WHERE request_id = ?
                AND customer_id = ?
                AND status = 'price_pending'
                AND technician_id IS NOT NULL";

    } else {
        exit("Invalid action");
    }

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("sii", $status, $request_id, $customer_id);

    $stmt->execute();

    header("Location: customer.php");
    exit();
}


// Get Customer Bookings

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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Bookings - SmartFix</title>

    <link rel="stylesheet" href="style.css?v=3">
</head>

<body>

    <h1>My Bookings</h1>

    <?php

    if ($requests->num_rows > 0) {

        while ($row = $requests->fetch_assoc()) {

            $technician = null;

            if (
                $row['status'] == 'accepted' &&
                !empty($row['technician_id'])
            ) {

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

            <p>
                Service:
                <?php echo htmlspecialchars($row['service_category']); ?>
            </p>

            <p>
                Problem:
                <?php echo htmlspecialchars($row['problem_description']); ?>
            </p>

            <p>
                Location:
                <?php echo htmlspecialchars($row['location']); ?>
            </p>

            <p>
                Status:
                <?php echo htmlspecialchars($row['status']); ?>
            </p>


            <!-- Show Price and Accept / Reject -->

            <?php if ($row['status'] == 'price_pending') { ?>

                <div class="price-details">

                    <h3>Technician Price</h3>

                    <p>
                        <strong>Price:</strong>
                        Rs. <?php echo number_format((float)$row['price'], 2); ?>
                    </p>

                    <p>Please accept or reject this price.</p>

                    <form method="POST" action="customer.php">

                        <input type="hidden"
                               name="request_id"
                               value="<?php echo $row['request_id']; ?>">

                        <button type="submit"
                                name="action"
                                value="accept_price"
                                class="accept-btn">
                            Accept Price
                        </button>

                        <button type="submit"
                                name="action"
                                value="reject_price"
                                class="reject-btn">
                            Reject Price
                        </button>

                    </form>

                </div>

            <?php } ?>


            <!-- Assigned Technician Details -->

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

                    <p>
                        Price:
                        Rs. <?php echo number_format((float)$row['price'], 2); ?>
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

    <a href="customer-dashboard.php" class="back-dashboard">
        ← Back to Dashboard
    </a>

</body>
</html>
