<?php
include 'connect.php';
include 'auth.php';
require_role('admin');

$counts = [
    'users' => (int)(mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) c FROM user"))['c'] ?? 0),
    'students' => (int)(mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) c FROM student"))['c'] ?? 0),
    'lecturers' => (int)(mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) c FROM lecture"))['c'] ?? 0),
    'modules' => (int)(mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) c FROM module"))['c'] ?? 0),
    'marks' => (int)(mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) c FROM marks"))['c'] ?? 0),
    'staff' => (int)(mysqli_fetch_assoc(mysqli_query($connect, "SELECT COUNT(*) c FROM user WHERE role IN ('admin','hr','hod','register')"))['c'] ?? 0),
];

$roleCounts = [];
$res = mysqli_query($connect, "SELECT role, COUNT(*) c FROM user GROUP BY role ORDER BY role");
while ($row = mysqli_fetch_assoc($res)) {
    $roleCounts[$row['role']] = (int)$row['c'];
}

$recentUsers = mysqli_query($connect, "
    SELECT user_id, email, role, fname, lname
    FROM user
    ORDER BY user_id DESC
    LIMIT 10
");

include 'header.php';
?>
<section class="admin-hero">
    <h3>Admin control panel</h3>
    <p>Manage every part of the student management system from one place.</p>
</section>

<section class="stat-grid">
    <div class="stat-card">
        <span class="stat-num"><?= $counts['users'] ?></span>
        <span class="stat-label">Users</span>
    </div>
    <div class="stat-card">
        <span class="stat-num"><?= $counts['staff'] ?></span>
        <span class="stat-label">Staff accounts</span>
    </div>
    <div class="stat-card">
        <span class="stat-num"><?= $counts['students'] ?></span>
        <span class="stat-label">Students</span>
    </div>
    <div class="stat-card">
        <span class="stat-num"><?= $counts['lecturers'] ?></span>
        <span class="stat-label">Lecturers</span>
    </div>
    <div class="stat-card">
        <span class="stat-num"><?= $counts['modules'] ?></span>
        <span class="stat-label">Modules</span>
    </div>
    <div class="stat-card">
        <span class="stat-num"><?= $counts['marks'] ?></span>
        <span class="stat-label">Marks</span>
    </div>
</section>

<section class="admin-actions">
    <h3>Manage sections</h3>
    <div class="action-grid">
        <a class="action-card" href="manageusers.php">Staff accounts<br><small>Create HR, HOD, Registrar, Admin</small></a>
        <a class="action-card" href="hrdashboard.php">Lecturers<br><small>Add, update, delete lecturers</small></a>
        <a class="action-card" href="registerdashboard.php">Students<br><small>Register and manage students</small></a>
        <a class="action-card" href="hoddashboard.php">Modules<br><small>Assign modules to lecturers</small></a>
        <a class="action-card" href="viewallmarks.php">All marks<br><small>View every mark record</small></a>
        <a class="action-card" href="login.php">Login page<br><small>Open public login</small></a>
    </div>
</section>

<section class="admin-tables">
    <h3>Accounts by role</h3>
    <table>
        <tr>
            <th>Role</th>
            <th>Count</th>
        </tr>
        <?php if (empty($roleCounts)): ?>
            <tr><td colspan="2">No users.</td></tr>
        <?php else: foreach ($roleCounts as $role => $count): ?>
            <tr>
                <td><?= htmlspecialchars($role) ?></td>
                <td><?= $count ?></td>
            </tr>
        <?php endforeach; endif; ?>
    </table>

    <h3>Recent users</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($recentUsers)): ?>
        <tr>
            <td><?= (int)$row['user_id'] ?></td>
            <td><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['role']) ?></td>
            <td>
                <?php if (in_array($row['role'], ['admin', 'hr', 'hod', 'register'], true)): ?>
                    <a href="manageusers.php?edit=<?= (int)$row['user_id'] ?>">edit</a>
                <?php elseif ($row['role'] === 'lecturer'): ?>
                    <a href="updatelecturer.php?id=<?= (int)$row['user_id'] ?>">edit</a>
                <?php elseif ($row['role'] === 'student'): ?>
                    <?php
                    $stu = mysqli_fetch_assoc(mysqli_query($connect, "SELECT s_id FROM student WHERE email='" . mysqli_real_escape_string($connect, $row['email']) . "'"));
                    if ($stu): ?>
                        <a href="updatestudent.php?id=<?= (int)$stu['s_id'] ?>">edit</a>
                    <?php endif; ?>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</section>
<?php include 'footer.php'; ?>
