<?php
session_start();
require 'connection.php';
$connect = Connect();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['register'])) {
    header("Location: register.php");
    exit;
}

try {
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($fullname === '' || $username === '' || $password === '') {
        throw new Exception("All fields are required.");
    }

    if (strlen($password) < 6) {
        throw new Exception("Password must be at least 6 characters.");
    }

    if ($password !== $confirm_password) {
        throw new Exception("Passwords do not match.");
    }

    // Check if username already exists
    $stmt = $connect->prepare("SELECT id FROM tbl_users WHERE username = :username");
    $stmt->execute([':username' => $username]);
    if ($stmt->fetch()) {
        throw new Exception("Username already exists. Please choose another.");
    }

    // Hash password and insert user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $connect->prepare("INSERT INTO tbl_users (fullname, username, password) VALUES (:fullname, :username, :password)");
    $stmt->execute([
        ':fullname' => $fullname,
        ':username' => $username,
        ':password' => $hashed_password
    ]);

    $_SESSION['toast'] = [
        'title' => 'Success',
        'body' => 'Account created successfully! Please login.',
        'type' => 'success'
    ];

    header("Location: login.php");
    exit;

} catch (Exception $e) {
    $_SESSION['toast'] = [
        'title' => 'Registration Failed',
        'body' => $e->getMessage(),
        'type' => 'danger'
    ];
    header("Location: register.php");
    exit;
}