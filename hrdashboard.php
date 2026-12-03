<?php
include 'connect.php';
include 'auth.php';
require_role('hr');

$select = mysqli_query($connect, "
    SELECT lecture.l_id, lecture.phone, user.user_id, user.email, user.fname, user.lname, user.pic
    FROM lecture
    INNER JOIN user ON lecture.userid = user.user_id
    ORDER BY user.fname, user.lname
");

include 'header.php';
?>
<br>
<?php if (is_admin()): ?>
    <a href="admindashboard.php">admin home</a>
<?php endif; ?>
<a href="insertlecturer.php">Add Lecturer</a>

<table>
    <tr>
        <th>Full name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Picture</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($select)): ?>
    <tr>
        <td><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td>
            <?php if ($row['pic'] !== ''): ?>
                <img src="image/<?= htmlspecialchars($row['pic']) ?>" alt="profile">
            <?php else: ?>
                —
            <?php endif; ?>
        </td>
        <td>
            <a href="updatelecturer.php?id=<?= (int)$row['user_id'] ?>">update</a>
            <a class="btn-delete" href="deletelecturer.php?id=<?= (int)$row['user_id'] ?>"
               onclick="return confirm('Delete this lecturer and related modules/marks?')">delete</a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php if (mysqli_num_rows($select) === 0): ?>
    <tr><td colspan="5">No lecturers yet.</td></tr>
    <?php endif; ?>
</table>
<?php include 'footer.php'; ?>
