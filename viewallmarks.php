<?php
include 'connect.php';
include 'auth.php';
require_role('admin');

$select = mysqli_query($connect, "
    SELECT marks.ma_id, marks.marksnumber, marks.type,
           module.code, module.name, module.department,
           student.f_name, student.l_name, student.email
    FROM marks
    INNER JOIN module ON marks.module = module.m_id
    INNER JOIN student ON marks.student = student.s_id
    ORDER BY module.code, student.f_name, student.l_name
");

include 'header.php';
?>
<h3>All marks</h3>
<a href="admindashboard.php">back</a>

<table>
    <tr>
        <th>Module</th>
        <th>Department</th>
        <th>Student</th>
        <th>Email</th>
        <th>Mark</th>
        <th>Type</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($select)): ?>
    <tr>
        <td><?= htmlspecialchars($row['code'] . ' - ' . $row['name']) ?></td>
        <td><?= htmlspecialchars($row['department']) ?></td>
        <td><?= htmlspecialchars($row['f_name'] . ' ' . $row['l_name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars((string)$row['marksnumber']) ?></td>
        <td><?= htmlspecialchars($row['type']) ?></td>
    </tr>
    <?php endwhile; ?>
    <?php if (mysqli_num_rows($select) === 0): ?>
    <tr><td colspan="6">No marks in the system yet.</td></tr>
    <?php endif; ?>
</table>
<?php include 'footer.php'; ?>
