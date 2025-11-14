<?php
include '../config/db.php';
session_start();

$action = $_GET['action'] ?? '';

if ($action === 'signup') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = $conn->prepare("INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
    if ($sql->execute([$first_name, $last_name, $email, $password])) {
        header("Location: Sign_in.php?signup_success=1");
        exit();
    } else {
        header("Location: Sign_up.php?error=1");
        exit();
    }

} elseif ($action === 'signin') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Pakai MySQLi style
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result(); // ambil hasil query

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            header("Location: ../pages/home.php");
            exit();
        } else {
            header("Location: Sign_in.php?error=password");
            exit();
        }
    } else {
        header("Location: Sign_in.php?error=email");
        exit();
    }

} else {
    header("Location: Sign_in.php");
    exit();
}

