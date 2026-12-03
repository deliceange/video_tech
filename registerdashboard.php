<?php
include 'connect.php';
include 'auth.php';
require_role('register');

$select = mysqli_query($connect, "
    SELECT student.s_id, student.f_name, student.l_name, student.pic,
           user.fname, user.lname, user.email AS user_email, user.pic AS user_pic
    FROM student
    INNER JOIN user ON student.email = user.email
");

include 'header.php';
?>
<br>
<?php if (is_admin()): ?>
    <a href="admindashboard.php">admin home</a>
<?php endif; ?>
<a href="insertstudent.php">Add Student</a>

<table>
    <tr>
        <th>Full name</th>
        <th>Email</th>
        <th>Picture</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($select)): ?>
    <tr>
        <td><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></td>
        <td><?= htmlspecialchars($row['user_email']) ?></td>
        <td>
            <?php if ($row['user_pic'] !== ''): ?>
                <img src="image/<?= htmlspecialchars($row['user_pic']) ?>" alt="profile">
            <?php else: ?>
                —
            <?php endif; ?>
        </td>
        <td>
            <a href="updatestudent.php?id=<?= (int)$row['s_id'] ?>">update</a>
            <a class="btn-delete" href="deletestudent.php?id=<?= (int)$row['s_id'] ?>"
               onclick="return confirm('Delete this student and their marks?')">delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php if (mysqli_num_rows($select) === 0): ?>
    <tr><td colspan="4">No students registered yet.</td></tr>
    <?php endif; ?>
</table>
<?php include 'footer.php'; ?>
