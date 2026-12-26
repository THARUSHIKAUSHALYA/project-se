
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_SESSION['user_id'];
    $request_id = $_POST['request_id'];
    $rating = $_POST['rating'];
    $comment = trim($_POST['comment']);

    // Check completed request belongs to customer
    $sql = "SELECT technician_id
            FROM service_requests
            WHERE request_id = ?
            AND customer_id = ?
            AND status = 'completed'";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $request_id, $customer_id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $request = $result->fetch_assoc();
        $technician_id = $request['technician_id'];

        if ($rating < 1 || $rating > 5) {
            exit("Invalid rating.");
        }

        // Insert review
        $sql = "INSERT INTO reviews
                (request_id, customer_id, technician_id, rating, comment)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "iiiis",
            $request_id,
            $customer_id,
            $technician_id,
            $rating,
            $comment
        );

        if ($stmt->execute()) {
            header("Location: my-reviews.php");
            exit();
        } else {
            echo "You have already reviewed this service.";
        }

    } else {
        echo "Invalid service request.";
    }
}
?>
