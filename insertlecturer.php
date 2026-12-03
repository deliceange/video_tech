<?php
include 'connect.php';
include 'auth.php';
include 'upload.php';
require_role('hr');

$message = '';

if (isset($_POST['addle'])) {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $filename = '';

    if ($fname === '' || $lname === '' || $email === '' || $phone === '' || $password === '') {
        $message = 'Please fill in all required fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email';
    } else {
        $emailSafe = mysqli_real_escape_string($connect, $email);
        $check = mysqli_query($connect, "SELECT user_id FROM user WHERE email='$emailSafe'");
        if (mysqli_num_rows($check) > 0) {
            $message = 'Email must be unique';
        } else {
            if (!empty($_FILES['image']['name'])) {
                $up = upload_image($_FILES['image'], 'lec');
                if (!$up['ok']) {
                    $message = $up['error'];
                } else {
                    $filename = $up['filename'];
                }
            }

            if ($message === '') {
                $fnameS = mysqli_real_escape_string($connect, $fname);
                $lnameS = mysqli_real_escape_string($connect, $lname);
                $emailS = mysqli_real_escape_string($connect, $email);
                $phoneS = mysqli_real_escape_string($connect, $phone);
                $passS = mysqli_real_escape_string($connect, $password);
                $picS = mysqli_real_escape_string($connect, $filename);

                mysqli_begin_transaction($connect);
                $insertUser = mysqli_query($connect, "
                    INSERT INTO user (email, role, fname, lname, pic, password)
                    VALUES ('$emailS', 'lecturer', '$fnameS', '$lnameS', '$picS', '$passS')
                ");
                $userId = (int)mysqli_insert_id($connect);
                $insertLec = $insertUser
                    ? mysqli_query($connect, "INSERT INTO lecture (phone, userid) VALUES ('$phoneS', '$userId')")
                    : false;

                if ($insertUser && $insertLec) {
                    mysqli_commit($connect);
                    header('Location: hrdashboard.php');
                    exit;
                }
                mysqli_rollback($connect);
                $message = 'Lecturer was not inserted';
            }
        }
    }
}

include 'header.php';
?>
<h3>Add Lecturer</h3>
<a href="hrdashboard.php">back</a>
<?php if ($message !== ''): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="" method="post" enctype="multipart/form-data">
    <label for="fname">First name</label>
    <input type="text" name="fname" id="fname" required>

    <label for="lname">Last name</label>
    <input type="text" name="lname" id="lname" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" required>

    <label for="phone">Phone</label>
    <input type="text" name="phone" id="phone" required>

    <label for="pimage">Profile picture</label>
    <input type="file" name="image" id="pimage" accept="image/*">

    <label for="password">Initial password</label>
    <input type="password" name="password" id="password" required>

    <input type="submit" value="Add lecturer" name="addle">
</form>
<?php include 'footer.php'; ?>
