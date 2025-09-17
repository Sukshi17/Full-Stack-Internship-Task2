<?php
session_start();
include 'db.php';

// Show errors (for debugging)
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    // Check if email exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists!'); window.location.href='login.html';</script>";
    } else {
        $insert = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $insert->bind_param("ss", $email, $password);

        if ($insert->execute()) {
            $_SESSION['user'] = $email;
            header("Location: profile.php");
            exit();
        } else {
            echo "DB Error: " . $conn->error;
        }
    }
}
?>
