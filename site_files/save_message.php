<?php
$host = "localhost";
$user = "BilokonD";
$pass = "223118denja";
$db = "store_website";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}

$name = trim($_POST['t1']);
$mail = trim($_POST['mail']);
$title = trim($_POST['title']);
$message = trim($_POST['textar1']);

if (empty($name) || empty($mail) || empty($title) || empty($message)) {
    echo "<script>alert('Помилка: усі поля повинні бути заповнені'); window.history.back();</script>";
    exit;
}

if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Помилка: некоректна email адреса'); window.history.back();</script>";
    exit;
}

$stmt = $conn->prepare("INSERT INTO messages (name, mail, title, message) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $mail, $title, $message);

if ($stmt->execute()) {
    echo "<script>alert('Дані успішно збережені!');</script>";
} else {
    echo "<script>alert('Помилка: " . $conn->error . "');</script>";
}

$stmt->close();
$conn->close();
?>