<?php
include 'connect.php';
include 'auth.php';
require_role('hod');

$message = '';
$lecturers = mysqli_query($connect, "
    SELECT lecture.l_id, user.fname, user.lname
    FROM lecture
    INNER JOIN user ON lecture.userid = user.user_id
    ORDER BY user.fname, user.lname
");

if (isset($_POST['assignmodule'])) {
    $code = trim($_POST['code'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $department = trim($_POST['department'] ?? '');
    $lecture = (int)($_POST['lecture'] ?? 0);

    if ($code === '' || $name === '' || $department === '' || $lecture <= 0) {
        $message = 'Please fill in all fields';
    } else {
        $code = mysqli_real_escape_string($connect, $code);
        $name = mysqli_real_escape_string($connect, $name);
        $department = mysqli_real_escape_string($connect, $department);
        $insert = mysqli_query($connect, "
            INSERT INTO module (code, name, department, lecture)
            VALUES ('$code', '$name', '$department', '$lecture')
        ");
        if ($insert) {
            header('Location: hoddashboard.php');
            exit;
        }
        $message = 'Module was not assigned';
    }
}

include 'header.php';
?>
<h3>Assign Module</h3>
<a href="hoddashboard.php">back</a>
<?php if ($message !== ''): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="" method="post">
    <label for="code">Module code</label>
    <input type="text" name="code" id="code" required>

    <label for="name">Module name</label>
    <input type="text" name="name" id="name" required>

    <label for="department">Department</label>
    <input type="text" name="department" id="department" required>

    <label for="lecture">Assign lecturer</label>
    <select name="lecture" id="lecture" required>
        <option value="">Select lecturer</option>
        <?php while ($lecturer = mysqli_fetch_assoc($lecturers)): ?>
            <option value="<?= (int)$lecturer['l_id'] ?>">
                <?= htmlspecialchars($lecturer['fname'] . ' ' . $lecturer['lname']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="submit" value="Assign module" name="assignmodule">
</form>
<?php include 'footer.php'; ?>
