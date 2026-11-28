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

    $sql = "INSERT INTO service_requests
            (customer_id, service_category, problem_description, location)
            VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("isss", $customer_id, $category, $problem, $location);

    if ($stmt->execute()) {
        echo "Service request submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

?>