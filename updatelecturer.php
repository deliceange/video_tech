<?php
include 'connect.php';
include 'auth.php';
include 'upload.php';
require_role('hr');

if (!isset($_GET['id'])) {
    header('Location: hrdashboard.php');
    exit;
}

$id = (int)$_GET['id'];
$select = mysqli_query($connect, "
    SELECT lecture.l_id, lecture.phone, user.user_id, user.email, user.fname, user.lname, user.pic, user.password
    FROM lecture
    INNER JOIN user ON lecture.userid = user.user_id
    WHERE user.user_id = '$id'
");
$row = mysqli_fetch_assoc($select);

if (!$row) {
    header('Location: hrdashboard.php');
    exit;
}

$message = '';
if (isset($_POST['updatele'])) {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $filename = $row['pic'];

    if ($fname === '' || $lname === '' || $email === '' || $phone === '') {
        $message = 'Please fill in all required fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email';
    } else {
        $emailSafe = mysqli_real_escape_string($connect, $email);
        $check = mysqli_query($connect, "SELECT user_id FROM user WHERE email='$emailSafe' AND user_id!='$id'");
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
                $picS = mysqli_real_escape_string($connect, $filename);

                if ($password !== '') {
                    $passS = mysqli_real_escape_string($connect, $password);
                    $updateUser = mysqli_query($connect, "
                        UPDATE user SET email='$emailS', fname='$fnameS', lname='$lnameS', pic='$picS', password='$passS'
                        WHERE user_id='$id'
                    ");
                } else {
                    $updateUser = mysqli_query($connect, "
                        UPDATE user SET email='$emailS', fname='$fnameS', lname='$lnameS', pic='$picS'
                        WHERE user_id='$id'
                    ");
                }
                $updateLec = mysqli_query($connect, "UPDATE lecture SET phone='$phoneS' WHERE userid='$id'");

                if ($updateUser && $updateLec) {
                    header('Location: hrdashboard.php');
                    exit;
                }
                $message = 'Lecturer was not updated';
            }
        }
    }
}

include 'header.php';
?>
<h3>Update Lecturer</h3>
<a href="hrdashboard.php">back</a>
<?php if ($message !== ''): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="?id=<?= $id ?>" method="post" enctype="multipart/form-data">
    <label for="fname">First name</label>
    <input type="text" name="fname" id="fname" value="<?= htmlspecialchars($row['fname']) ?>" required>

    <label for="lname">Last name</label>
    <input type="text" name="lname" id="lname" value="<?= htmlspecialchars($row['lname']) ?>" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($row['email']) ?>" required>

    <label for="phone">Phone</label>
    <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($row['phone']) ?>" required>

    <label for="pimage">Profile picture</label>
    <?php if ($row['pic'] !== ''): ?>
        <img src="image/<?= htmlspecialchars($row['pic']) ?>" alt="current profile" class="preview-img">
    <?php endif; ?>
    <input type="file" name="image" id="pimage" accept="image/*">

    <label for="password">New password (optional)</label>
    <input type="password" name="password" id="password" autocomplete="new-password">

    <input type="submit" value="Update lecturer" name="updatele">
</form>
<?php include 'footer.php'; ?>
