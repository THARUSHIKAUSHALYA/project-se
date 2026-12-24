
<?php

session_start();

include 'db.php';

if (!isset($_SESSION['user_id']) ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] != 'customer') {

    die("Please login as a customer.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $customer_id = $_SESSION['user_id'];

    $category = $_POST['category'];
    $problem = $_POST['problem'];
    $location = $_POST['location'];

    $service_area = $_POST['service_area'];
    $exact_address = $_POST['exact_address'];

    $sql = "INSERT INTO service_requests
            (customer_id, service_category, problem_description,
             location, service_area, exact_address)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "isssss",
        $customer_id,
        $category,
        $problem,
        $location,
        $service_area,
        $exact_address
    );

//not send the duplicate request
   if ($stmt->execute()) {

    $_SESSION['success_message'] = "Service request submitted successfully!";

    header("Location: find-technician.php");
    exit();

} else {
    echo "Error: " . $stmt->error;
}

    $stmt->close();
    $conn->close();
}

?>
