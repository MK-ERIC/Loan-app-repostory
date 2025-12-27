<?php
session_start();
require_once "public/db_connection.php"; // Include your PDO connection

if(isset($_POST['fullname'], $_POST['email'], $_POST['phone'], $_POST['password'], $_POST['confirm_password'])){
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password !== $confirm_password){
        $_SESSION['error'] = "Passwords do not match!";
        header("Location: index.php");
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_BCRYPT);

    // Check if email exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);

    if($stmt->rowCount() > 0){
        $_SESSION['error'] = "Email already registered!";
        header("Location: index.php");
        exit;
    }

    // Insert new user
    $stmt = $pdo->prepare("INSERT INTO users (fullname, email, phone, password) VALUES (:fullname, :email, :phone, :password)");
    $result = $stmt->execute([
        'fullname' => $fullname,
        'email' => $email,
        'phone' => $phone,
        'password' => $hashed_password
    ]);

    if($result){
        $_SESSION['success'] = "Registration successful! You can login now.";
        header("Location: index.php");
        exit;
    } else {
        $_SESSION['error'] = "Registration failed. Try again!";
        header("Location: index.php");
        exit;
    }

} else {
    $_SESSION['error'] = "Please fill in all fields!";
    header("Location: index.php");
    exit;
}
?>
