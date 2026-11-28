<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirmPassword'];
    $role = $_POST['role'];

    $serviceCategory = "";
    $serviceArea = "";

    if ($password !== $confirmPassword) {
        die("Passwords do not match.");
    }

    if ($role == "technician") {
        $serviceCategory = $_POST['serviceCategory']??'';
        $serviceArea = $_POST['serviceArea']??'';
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users
    (name, email, phone, password, role, service_category, service_area)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssss",
        $name,
        $email,
        $phone,
        $hashedPassword,
        $role,
        $serviceCategory,
        $serviceArea
    );

    if ($stmt->execute()) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}

?>