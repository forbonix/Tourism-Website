<?php
session_start();
$conn = new mysqli("localhost","root","","tourism");
if ($conn->connect_error) { die("Connection failed: ".$conn->connect_error); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // check if user exists
    $check = $conn->prepare("SELECT * FROM users WHERE email=? OR username=?");
    $check->bind_param("ss",$email,$username);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $_SESSION['error'] = "Email or Username already exists!";
        header("Location: home.php");  // back to home with error
        exit;
    }

    // insert new user
    $stmt = $conn->prepare("INSERT INTO users(fullname,username,email,password) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss",$fullname,$username,$email,$password);

    if ($stmt->execute()) {
        $_SESSION['fullname'] = $fullname;
        $_SESSION['username'] = $username;
        header("Location: home.php");  // ✅ go to home page
        exit;
    } else {
        $_SESSION['error'] = "Signup failed!";
        header("Location: home.php");
        exit;
    }
}
