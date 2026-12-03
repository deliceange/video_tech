<?php
include 'connect.php';
include 'auth.php';
require_role('hod');

if (!isset($_GET['id'])) {
    header('Location: hoddashboard.php');
    exit;
}

$id = (int)$_GET['id'];
$moduleResult = mysqli_query($connect, "SELECT * FROM module WHERE m_id='$id'");
$module = mysqli_fetch_assoc($moduleResult);

if (!$module) {
    header('Location: hoddashboard.php');
    exit;
}

$lecturers = mysqli_query($connect, "
    SELECT lecture.l_id, user.fname, user.lname
    FROM lecture
    INNER JOIN user ON lecture.userid = user.user_id
    ORDER BY user.fname, user.lname
");

$message = '';
if (isset($_POST['updatemodule'])) {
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
        $update = mysqli_query($connect, "
            UPDATE module SET code='$code', name='$name', department='$department', lecture='$lecture'
            WHERE m_id='$id'
        ");
        if ($update) {
            header('Location: hoddashboard.php');
            exit;
        }
        $message = 'Module was not updated';
    }
}

include 'header.php';
?>
<h3>Update Module</h3>
<a href="hoddashboard.php">back</a>
<?php if ($message !== ''): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="?id=<?= $id ?>" method="post">
    <label for="code">Module code</label>
    <input type="text" name="code" id="code" value="<?= htmlspecialchars($module['code']) ?>" required>

    <label for="name">Module name</label>
    <input type="text" name="name" id="name" value="<?= htmlspecialchars($module['name']) ?>" required>

    <label for="department">Department</label>
    <input type="text" name="department" id="department" value="<?= htmlspecialchars($module['department']) ?>" required>

    <label for="lecture">Assign lecturer</label>
    <select name="lecture" id="lecture" required>
        <?php while ($lecturer = mysqli_fetch_assoc($lecturers)): ?>
            <option value="<?= (int)$lecturer['l_id'] ?>" <?= $lecturer['l_id'] == $module['lecture'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($lecturer['fname'] . ' ' . $lecturer['lname']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <input type="submit" value="Update module" name="updatemodule">
</form>
<?php include 'footer.php'; ?>
