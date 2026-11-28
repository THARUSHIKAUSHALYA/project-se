
<?php

session_start();

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            if ($user['role'] == "technician" &&
                $user['verification_status'] != "verified") {

                die("Your account is waiting for admin verification.");

            }

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == "customer") {
                header("Location: customer-dashboard.html");
                exit();
            }

            if ($user['role'] == "technician") {
                header("Location: tecnician_dashboad.php");
                exit();
            }

        } else {
            echo "Incorrect password.";
        }

    } else {
        echo "Email not found.";
    }

    $stmt->close();
    $conn->close();
}

?>
