<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('admin');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $name = trim($_POST['full_name'] ?? '');
        $username = strtolower(trim($_POST['username'] ?? ''));
        $email = strtolower(trim($_POST['email'] ?? ''));
        $role = $_POST['role'] ?? '';
        $password = $_POST['password'] ?? '';

        if (
            $name === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !in_array($role, ['student', 'teacher', 'admin'], true) || strlen($password) < 8
        ) {
            $error = 'Please provide valid account details. Password must be at least 8 characters.';
        } else {
            try {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO users (full_name, username, email, password_hash, role) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('sssss', $name, $username, $email, $hash, $role);
                $stmt->execute();
                $stmt->close();
                flash('Account created successfully.');
                go('admin/users.php');
            } catch (mysqli_sql_exception $exception) {
                $error = 'That username or email address is already registered.';
            }
        }
    }

    if (isset($_POST['remove_account'])) {
        $accountId = filter_input(INPUT_POST, 'account_id', FILTER_VALIDATE_INT);
        $adminId = (int) current_user()['id'];

        if (!$accountId || $accountId === $adminId) {
            $error = 'You cannot remove your own currently logged-in administrator account.';
        } else {
            // Related requirements and assignments follow the foreign-key cascade rules in schema.sql.
            $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
            $stmt->bind_param('i', $accountId);
            $stmt->execute();
            $removed = $stmt->affected_rows;
            $stmt->close();

            flash($removed ? 'Account removed successfully.' : 'The selected account could not be found.');
            go('admin/users.php');
        }
    }
}

$students = db_all($conn, "SELECT id, full_name, username, email FROM users WHERE role = 'student' ORDER BY full_name");
$staff = db_all($conn, "SELECT id, full_name, username, email, role FROM users WHERE role IN ('teacher', 'admin') ORDER BY role, full_name");

page_header('Manage accounts');
notice();
?>
<h1>Manage accounts</h1>
<p class="muted">Create accounts and remove accounts that are no longer needed. Account roles cannot be changed here.
</p>
<?php if ($error !== ''): ?>
    <p class="error"><?= e($error) ?></p><?php endif; ?>

<section class="panel">
    <h2>Add account</h2>
    <form method="post" action="<?= e(url_for('admin/users.php')) ?>">
        <?php csrf_field(); ?>
        <input type="hidden" name="add" value="1">
        <div class="form-grid">
            <label>Full name<input name="full_name" maxlength="150" required></label>
            <label>Username<input name="username" maxlength="40" required></label>
            <label>Email<input type="email" name="email" maxlength="190" required></label>
            <label>Role
                <select name="role" required>
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                    <option value="admin">Admin</option>
                </select>
            </label>
            <label>Password<input type="password" name="password" minlength="8" required></label>
        </div>
        <button class="btn" type="submit">Create account</button>
    </form>
</section>

<?php foreach (['Student Accounts' => $students, 'Teacher and Admin Accounts' => $staff] as $label => $accounts): ?>
    <section class="panel">
        <h2><?= e($label) ?> <span class="muted">(<?= count($accounts) ?>)</span></h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th><?php if ($label !== 'Student Accounts'): ?>
                            <th>Role</th><?php endif; ?>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!$accounts): ?>
                        <tr>
                            <td colspan="5">No accounts found.</td>
                        </tr>
                    <?php else:
                        foreach ($accounts as $account): ?>
                            <tr>
                                <td><?= e($account['full_name']) ?></td>
                                <td><?= e($account['username']) ?></td>
                                <td><?= e($account['email']) ?></td>
                                <?php if (isset($account['role'])): ?>
                                    <td><?= e(ucfirst($account['role'])) ?></td><?php endif; ?>
                                <td>
                                    <?php if ((int) $account['id'] === (int) current_user()['id']): ?>
                                        <span class="muted">Current account</span>
                                    <?php else: ?>
                                        <form method="post" action="<?= e(url_for('admin/users.php')) ?>"
                                            onsubmit="return confirm('Remove the account for <?= e($account['full_name']) ?>? This may also remove related requirements and assignments. This action cannot be undone.');">
                                            <?php csrf_field(); ?>
                                            <input type="hidden" name="account_id" value="<?= (int) $account['id'] ?>">
                                            <button class="btn danger" type="submit" name="remove_account" value="1">Remove
                                                account</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endforeach; ?>
<?php page_footer(); ?>