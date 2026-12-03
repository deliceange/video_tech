<?php
include 'connect.php';
include 'auth.php';
include 'upload.php';
require_role('register');

if (!isset($_GET['id'])) {
    header('Location: registerdashboard.php');
    exit;
}

$id = (int)$_GET['id'];
$studentQuery = mysqli_query($connect, "
    SELECT student.*, user.user_id, user.fname AS user_fname, user.lname AS user_lname,
           user.email AS user_email, user.pic AS user_pic, user.password
    FROM student
    INNER JOIN user ON student.email = user.email
    WHERE student.s_id = '$id'
");
$student = mysqli_fetch_assoc($studentQuery);

if (!$student) {
    header('Location: registerdashboard.php');
    exit;
}

$message = '';
if (isset($_POST['updatestudent'])) {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $filename = $student['user_pic'];

    if ($fname === '' || $lname === '' || $email === '') {
        $message = 'Please fill in all required fields';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email';
    } else {
        $emailSafe = mysqli_real_escape_string($connect, $email);
        $userId = (int)$student['user_id'];
        $check = mysqli_query($connect, "SELECT user_id FROM user WHERE email='$emailSafe' AND user_id!='$userId'");
        if (mysqli_num_rows($check) > 0) {
            $message = 'Email must be unique';
        } else {
            if (!empty($_FILES['image']['name'])) {
                $up = upload_image($_FILES['image'], 'stu');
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
                $picS = mysqli_real_escape_string($connect, $filename);

                mysqli_begin_transaction($connect);
                if ($password !== '') {
                    $passS = mysqli_real_escape_string($connect, $password);
                    $updateUser = mysqli_query($connect, "
                        UPDATE user SET email='$emailS', fname='$fnameS', lname='$lnameS', pic='$picS', password='$passS'
                        WHERE user_id='$userId'
                    ");
                } else {
                    $updateUser = mysqli_query($connect, "
                        UPDATE user SET email='$emailS', fname='$fnameS', lname='$lnameS', pic='$picS'
                        WHERE user_id='$userId'
                    ");
                }
                $updateStudent = mysqli_query($connect, "
                    UPDATE student SET f_name='$fnameS', l_name='$lnameS', email='$emailS', pic='$picS'
                    WHERE s_id='$id'
                ");

                if ($updateUser && $updateStudent) {
                    mysqli_commit($connect);
                    header('Location: registerdashboard.php');
                    exit;
                }
                mysqli_rollback($connect);
                $message = 'Student was not updated';
            }
        }
    }
}

include 'header.php';
?>
<h3>Update Student</h3>
<a href="registerdashboard.php">back</a>
<?php if ($message !== ''): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="?id=<?= $id ?>" method="post" enctype="multipart/form-data">
    <label for="fname">First name</label>
    <input type="text" name="fname" id="fname" value="<?= htmlspecialchars($student['user_fname']) ?>" required>

    <label for="lname">Last name</label>
    <input type="text" name="lname" id="lname" value="<?= htmlspecialchars($student['user_lname']) ?>" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="<?= htmlspecialchars($student['user_email']) ?>" required>

    <label for="pimage">Profile picture</label>
    <?php if ($student['user_pic'] !== ''): ?>
        <img src="image/<?= htmlspecialchars($student['user_pic']) ?>" alt="current profile" class="preview-img">
    <?php endif; ?>
    <input type="file" name="image" id="pimage" accept="image/*">

    <label for="password">New password (optional)</label>
    <input type="password" name="password" id="password" autocomplete="new-password">

    <input type="submit" value="Update student" name="updatestudent">
</form>
<?php include 'footer.php'; ?>
