<?php
$page_title = 'Manage Teachers';
require_once __DIR__ . '/../includes/admin_header.php';

$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $qualification = trim($_POST['qualification'] ?? '');
    $specialization = trim($_POST['specialization'] ?? '');
    $status = $_POST['status'] ?? 'Active';
    $teacher_id = $_POST['teacher_id'] ?? '';

    if (empty($first_name) || empty($last_name) || empty($email)) {
        $error = 'First name, last name, and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        try {
            if ($teacher_id) {
                $stmt = $pdo->prepare("UPDATE teachers SET first_name=?, last_name=?, email=?, phone=?, qualification=?, specialization=?, status=? WHERE id=?");
                $stmt->execute([$first_name, $last_name, $email, $phone, $qualification, $specialization, $status, $teacher_id]);
                $message = 'Teacher updated successfully!';
            } else {
                $stmt = $pdo->prepare("INSERT INTO teachers (first_name, last_name, email, phone, qualification, specialization, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $email, $phone, $qualification, $specialization, $status]);
                $message = 'Teacher added successfully!';
            }
        } catch(PDOException $e) {
            $error = 'Error: ' . ($e->errorInfo[1] == 1062 ? 'Email already exists.' : $e->getMessage());
        }
    }
}

if (isset($_GET['delete'])) {
    try {
        $pdo->prepare("DELETE FROM teachers WHERE id = ?")->execute([$_GET['delete']]);
        $message = 'Teacher deleted successfully!';
    } catch(PDOException $e) {
        $error = 'Delete failed.';
    }
}

$teachers = [];
try {
    $stmt = $pdo->query("SELECT * FROM teachers ORDER BY last_name, first_name");
    $teachers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

$edit_teacher = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM teachers WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_teacher = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<div class="container">
    <div class="action-bar">
        <h1>Manage Teachers</h1>
        <?php if ($action === 'list'): ?>
            <a href="?action=add" class="btn btn-primary btn-sm">+ Add Teacher</a>
        <?php else: ?>
            <a href="teachers.php" class="btn btn-secondary btn-sm">&larr; Back to List</a>
        <?php endif; ?>
    </div>

    <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

    <?php if ($action === 'add' || $edit_teacher): ?>
        <div class="card">
            <h2><?php echo $edit_teacher ? 'Edit Teacher' : 'Add New Teacher'; ?></h2>
            <form method="POST" action="">
                <input type="hidden" name="teacher_id" value="<?php echo $edit_teacher['id'] ?? ''; ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($edit_teacher['first_name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($edit_teacher['last_name'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($edit_teacher['email'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($edit_teacher['phone'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Qualification</label>
                        <input type="text" name="qualification" value="<?php echo htmlspecialchars($edit_teacher['qualification'] ?? ''); ?>" placeholder="e.g. M.Ed, Ph.D">
                    </div>
                    <div class="form-group">
                        <label>Specialization</label>
                        <input type="text" name="specialization" value="<?php echo htmlspecialchars($edit_teacher['specialization'] ?? ''); ?>" placeholder="e.g. Mathematics">
                    </div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status">
                        <option value="Active" <?php echo (($edit_teacher['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo (($edit_teacher['status'] ?? '') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $edit_teacher ? 'Update Teacher' : 'Add Teacher'; ?></button>
            </form>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Qualification</th>
                        <th>Specialization</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($teachers)): ?>
                    <tr><td colspan="8" style="text-align:center;color:#888;">No teachers found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($teachers as $t): ?>
                    <tr>
                        <td><?php echo $t['id']; ?></td>
                        <td><?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($t['email']); ?></td>
                        <td><?php echo htmlspecialchars($t['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($t['qualification'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($t['specialization'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($t['status']); ?></td>
                        <td>
                            <a href="?edit=<?php echo $t['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                            <a href="?delete=<?php echo $t['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
