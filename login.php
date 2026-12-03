<?php
session_start();
include 'connect.php';

$error = '';

if (isset($_POST['login'])) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['pass'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email and password are required';
    } else {
        $emailSafe = mysqli_real_escape_string($connect, $email);
        $select = mysqli_query($connect, "SELECT * FROM user WHERE email='$emailSafe' LIMIT 1");
        if ($select && mysqli_num_rows($select) > 0) {
            $row = mysqli_fetch_assoc($select);
            if ($row['password'] === $password) {
                $_SESSION['userid'] = $row['user_id'];
                $_SESSION['role'] = $row['role'];
                $_SESSION['email'] = $row['email'];
                header('Location: roleexec.php');
                exit;
            }
            $error = 'Incorrect password';
        } else {
            $error = 'Incorrect email';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Student Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Student Management System</h1>
    <?php if ($error !== ''): ?>
        <p class="error login-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form action="" method="post">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" required autocomplete="username">
        <label for="pass">Password</label>
        <input type="password" name="pass" id="pass" required autocomplete="current-password">
        <button type="submit" name="login">Login</button>
    </form>
    <p class="login-hint">Admin · HR · HOD · Registrar · Lecturer · Student</p>
</body>
</html>
