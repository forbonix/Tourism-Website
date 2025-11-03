<?php
session_start();
include("db.php"); // Make sure this connects to your DB

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? OR username=?");
    $stmt->bind_param("ss", $email, $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            // Store user info in session
            $_SESSION['id'] = $user['id'];             // <-- Added user ID
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['username'] = $user['username'];

            header("Location: home.php"); // Redirect to home page
            exit;
        } else {
            $_SESSION['error'] = "Incorrect password!";
            header("Location: home.php"); // Back to login page
            exit;
        }
    } else {
        $_SESSION['error'] = "User not found!";
        header("Location: home.php"); // Back to login page
        exit;
    }
}
?>
