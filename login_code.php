<?php
session_start();
require_once "public/db_connection.php"; // Include your PDO connection

if(isset($_POST['email'], $_POST['password'])){
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch user by email
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){
        // Verify password
        if(password_verify($password, $user['password'])){
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['success'] = "Welcome, " . $user['fullname'];
            header("Location: public/dashboard.php"); // redirect to your dashboard
            exit;
        } else {
            $_SESSION['error'] = "Incorrect password!";
            header("Location: index.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "Email not registered!";
        header("Location: index.php");
        exit;
    }

} else {
    $_SESSION['error'] = "Please fill in all fields!";
    header("Location: index.php");
    exit;
}
?>
<!-- working -->