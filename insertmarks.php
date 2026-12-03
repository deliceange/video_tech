<?php
include 'connect.php';
include 'auth.php';
require_role('lecturer');

$userid = (int)$_SESSION['userid'];
$selectedModule = isset($_GET['module_id']) ? (int)$_GET['module_id'] : 0;
$message = '';

$modules = mysqli_query($connect, "
    SELECT module.m_id, module.code, module.name
    FROM module
    INNER JOIN lecture ON module.lecture = lecture.l_id
    WHERE lecture.userid = '$userid'
    ORDER BY module.code
");
$students = mysqli_query($connect, "SELECT s_id, f_name, l_name, email FROM student ORDER BY f_name, l_name");

if (isset($_POST['insertmark'])) {
    $module = (int)($_POST['module'] ?? 0);
    $student = (int)($_POST['student'] ?? 0);
    $marksnumber = (int)($_POST['marksnumber'] ?? -1);
    $type = trim($_POST['type'] ?? '');

    $checkmodule = mysqli_query($connect, "
        SELECT module.m_id
        FROM module
        INNER JOIN lecture ON module.lecture = lecture.l_id
        WHERE lecture.userid = '$userid' AND module.m_id = '$module'
    ");

    if ($module <= 0 || mysqli_num_rows($checkmodule) === 0) {
        $message = 'You can only add marks for your assigned modules';
    } elseif ($student <= 0 || $marksnumber < 0 || $marksnumber > 100 || $type === '') {
        $message = 'Please enter a valid student, mark from 0 to 100, and type';
    } else {
        $typeSafe = mysqli_real_escape_string($connect, $type);
        $insert = mysqli_query($connect, "
            INSERT INTO marks (module, student, marksnumber, type)
            VALUES ('$module', '$student', '$marksnumber', '$typeSafe')
        ");
        if ($insert) {
            header('Location: viewmarks.php?module_id=' . $module);
            exit;
        }
        $message = 'Marks were not inserted';
    }
}

include 'header.php';
?>
<h3>Insert Marks</h3>
<a href="lecturerdashboard.php">back</a>
<?php if ($message !== ''): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="" method="post">
    <label for="module">Module</label>
    <select name="module" id="module" required>
        <option value="">Select module</option>
        <?php while ($module = mysqli_fetch_assoc($modules)): ?>
            <option value="<?= (int)$module['m_id'] ?>" <?= $module['m_id'] == $selectedModule ? 'selected' : '' ?>>
                <?= htmlspecialchars($module['code'] . ' - ' . $module['name']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label for="student">Student</label>
    <select name="student" id="student" required>
        <option value="">Select student</option>
        <?php while ($student = mysqli_fetch_assoc($students)): ?>
            <option value="<?= (int)$student['s_id'] ?>">
                <?= htmlspecialchars($student['f_name'] . ' ' . $student['l_name'] . ' - ' . $student['email']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label for="marksnumber">Mark (0–100)</label>
    <input type="number" name="marksnumber" id="marksnumber" min="0" max="100" required>

    <label for="type">Type</label>
    <input type="text" name="type" id="type" placeholder="CAT, exam, assignment" required>

    <input type="submit" value="Insert marks" name="insertmark">
</form>
<?php include 'footer.php'; ?>
