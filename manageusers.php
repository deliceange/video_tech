<?php
include 'connect.php';
include 'auth.php';
require_role('admin');

$message = '';
$staffRoles = ['admin', 'hr', 'hod', 'register'];

$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$editing = null;
if ($editId > 0) {
    $editing = mysqli_fetch_assoc(mysqli_query($connect, "
        SELECT * FROM user WHERE user_id='$editId' AND role IN ('admin','hr','hod','register')
    "));
    if (!$editing) {
        header('Location: manageusers.php');
        exit;
    }
}

if (isset($_POST['createuser'])) {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';

    if ($fname === '' || $lname === '' || $email === '' || $password === '' || !in_array($role, $staffRoles, true)) {
        $message = 'Please fill all fields with a valid staff role';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email';
    } else {
        $emailSafe = mysqli_real_escape_string($connect, $email);
        $check = mysqli_query($connect, "SELECT user_id FROM user WHERE email='$emailSafe'");
        if (mysqli_num_rows($check) > 0) {
            $message = 'Email must be unique';
        } else {
            $fnameS = mysqli_real_escape_string($connect, $fname);
            $lnameS = mysqli_real_escape_string($connect, $lname);
            $passS = mysqli_real_escape_string($connect, $password);
            $roleS = mysqli_real_escape_string($connect, $role);
            $ok = mysqli_query($connect, "
                INSERT INTO user (email, role, fname, lname, pic, password)
                VALUES ('$emailSafe', '$roleS', '$fnameS', '$lnameS', '', '$passS')
            ");
            if ($ok) {
                header('Location: manageusers.php');
                exit;
            }
            $message = 'Account was not created';
        }
    }
}

if (isset($_POST['updateuser']) && $editing) {
    $fname = trim($_POST['fname'] ?? '');
    $lname = trim($_POST['lname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? '';
    $id = (int)$editing['user_id'];
    $selfId = (int)$_SESSION['userid'];

    if ($fname === '' || $lname === '' || $email === '' || !in_array($role, $staffRoles, true)) {
        $message = 'Please fill all fields with a valid staff role';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email';
    } elseif ($id === $selfId && $role !== 'admin') {
        $message = 'You cannot remove your own admin role';
    } else {
        $emailSafe = mysqli_real_escape_string($connect, $email);
        $check = mysqli_query($connect, "SELECT user_id FROM user WHERE email='$emailSafe' AND user_id!='$id'");
        if (mysqli_num_rows($check) > 0) {
            $message = 'Email must be unique';
        } else {
            $fnameS = mysqli_real_escape_string($connect, $fname);
            $lnameS = mysqli_real_escape_string($connect, $lname);
            $roleS = mysqli_real_escape_string($connect, $role);
            $picS = mysqli_real_escape_string($connect, $editing['pic'] ?? '');

            if ($password !== '') {
                $passS = mysqli_real_escape_string($connect, $password);
                $ok = mysqli_query($connect, "
                    UPDATE user SET email='$emailSafe', role='$roleS', fname='$fnameS', lname='$lnameS', pic='$picS', password='$passS'
                    WHERE user_id='$id'
                ");
            } else {
                $ok = mysqli_query($connect, "
                    UPDATE user SET email='$emailSafe', role='$roleS', fname='$fnameS', lname='$lnameS', pic='$picS'
                    WHERE user_id='$id'
                ");
            }

            if ($ok) {
                header('Location: manageusers.php');
                exit;
            }
            $message = 'Account was not updated';
        }
    }
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $selfId = (int)$_SESSION['userid'];
    if ($id === $selfId) {
        $message = 'You cannot delete your own account';
    } else {
        $target = mysqli_fetch_assoc(mysqli_query($connect, "
            SELECT * FROM user WHERE user_id='$id' AND role IN ('admin','hr','hod','register')
        "));
        if ($target) {
            mysqli_query($connect, "DELETE FROM user WHERE user_id='$id'");
            header('Location: manageusers.php');
            exit;
        }
    }
}

$staff = mysqli_query($connect, "
    SELECT user_id, email, role, fname, lname
    FROM user
    WHERE role IN ('admin','hr','hod','register')
    ORDER BY FIELD(role,'admin','hr','hod','register'), fname, lname
");

include 'header.php';
?>
<h3>Manage staff accounts</h3>
<a href="admindashboard.php">back</a>
<?php if ($message !== ''): ?>
    <p class="error"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form action="<?= $editing ? '?edit=' . (int)$editing['user_id'] : '' ?>" method="post">
    <h4><?= $editing ? 'Update account' : 'Create staff account' ?></h4>

    <label for="fname">First name</label>
    <input type="text" name="fname" id="fname"
           value="<?= htmlspecialchars($editing['fname'] ?? '') ?>" required>

    <label for="lname">Last name</label>
    <input type="text" name="lname" id="lname"
           value="<?= htmlspecialchars($editing['lname'] ?? '') ?>" required>

    <label for="email">Email</label>
    <input type="email" name="email" id="email"
           value="<?= htmlspecialchars($editing['email'] ?? '') ?>" required>

    <label for="role">Role</label>
    <select name="role" id="role" required>
        <?php foreach ($staffRoles as $r): ?>
            <option value="<?= $r ?>" <?= (($editing['role'] ?? '') === $r) ? 'selected' : '' ?>>
                <?= ucfirst($r === 'register' ? 'registrar' : $r) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="password">Password <?= $editing ? '(leave blank to keep)' : '' ?></label>
    <input type="password" name="password" id="password"
           <?= $editing ? '' : 'required' ?> autocomplete="new-password">

    <input type="submit" name="<?= $editing ? 'updateuser' : 'createuser' ?>"
           value="<?= $editing ? 'Update account' : 'Create account' ?>">

    <?php if ($editing): ?>
        <a class="form-link" href="manageusers.php">Cancel edit</a>
    <?php endif; ?>
</form>

<table>
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Action</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($staff)): ?>
    <tr>
        <td><?= htmlspecialchars($row['fname'] . ' ' . $row['lname']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['role'] === 'register' ? 'registrar' : $row['role']) ?></td>
        <td>
            <a href="manageusers.php?edit=<?= (int)$row['user_id'] ?>">edit</a>
            <?php if ((int)$row['user_id'] !== (int)$_SESSION['userid']): ?>
                <a class="btn-delete" href="manageusers.php?delete=<?= (int)$row['user_id'] ?>"
                   onclick="return confirm('Delete this staff account?')">delete</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
<?php include 'footer.php'; ?>
