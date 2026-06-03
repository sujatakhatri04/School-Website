<?php
$page_title = 'Manage Students';
require_once __DIR__ . '/../includes/admin_header.php';

$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date_of_birth = $_POST['date_of_birth'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $address = trim($_POST['address'] ?? '');
    $class_id = $_POST['class_id'] ?? '';
    $status = $_POST['status'] ?? 'Active';
    $student_id = $_POST['student_id'] ?? '';

    if (empty($first_name) || empty($last_name) || empty($email)) {
        $error = 'First name, last name, and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        try {
            if ($student_id) {
                $stmt = $pdo->prepare("UPDATE students SET first_name=?, last_name=?, email=?, phone=?, date_of_birth=?, gender=?, address=?, class_id=?, status=? WHERE id=?");
                $stmt->execute([$first_name, $last_name, $email, $phone, $date_of_birth ?: null, $gender, $address, $class_id ?: null, $status, $student_id]);
                $message = 'Student updated successfully!';
            } else {
                $stmt = $pdo->prepare("INSERT INTO students (first_name, last_name, email, phone, date_of_birth, gender, address, class_id, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$first_name, $last_name, $email, $phone, $date_of_birth ?: null, $gender, $address, $class_id ?: null, $status]);
                $message = 'Student added successfully!';
            }
        } catch(PDOException $e) {
            $error = 'Error: ' . ($e->errorInfo[1] == 1062 ? 'Email already exists.' : $e->getMessage());
        }
    }
}

// Handle delete
if (isset($_GET['delete'])) {
    try {
        $pdo->prepare("DELETE FROM students WHERE id = ?")->execute([$_GET['delete']]);
        $message = 'Student deleted successfully!';
    } catch(PDOException $e) {
        $error = 'Delete failed.';
    }
}

// Fetch students for list
$students = [];
try {
    $stmt = $pdo->query("
        SELECT s.*, c.class_name 
        FROM students s 
        LEFT JOIN classes c ON s.class_id = c.id 
        ORDER BY s.last_name, s.first_name
    ");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// Fetch classes for dropdown
$classes = [];
try {
    $classes = $pdo->query("SELECT id, class_name FROM classes ORDER BY class_name")->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

// Fetch single student for edit
$edit_student = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_student = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<div class="container">
    <div class="action-bar">
        <h1>Manage Students</h1>
        <?php if ($action === 'list'): ?>
            <a href="?action=add" class="btn btn-primary btn-sm">+ Add Student</a>
        <?php else: ?>
            <a href="students.php" class="btn btn-secondary btn-sm">&larr; Back to List</a>
        <?php endif; ?>
    </div>

    <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

    <?php if ($action === 'add' || $edit_student): ?>
        <div class="card">
            <h2><?php echo $edit_student ? 'Edit Student' : 'Add New Student'; ?></h2>
            <form method="POST" action="">
                <input type="hidden" name="student_id" value="<?php echo $edit_student['id'] ?? ''; ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" value="<?php echo htmlspecialchars($edit_student['first_name'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" value="<?php echo htmlspecialchars($edit_student['last_name'] ?? ''); ?>" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($edit_student['email'] ?? ''); ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?php echo htmlspecialchars($edit_student['phone'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" name="date_of_birth" value="<?php echo $edit_student['date_of_birth'] ?? ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="">Select</option>
                            <option value="Male" <?php echo (($edit_student['gender'] ?? '') === 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (($edit_student['gender'] ?? '') === 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo (($edit_student['gender'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Class</label>
                        <select name="class_id">
                            <option value="">-- No Class --</option>
                            <?php foreach ($classes as $class): ?>
                            <option value="<?php echo $class['id']; ?>" <?php echo (($edit_student['class_id'] ?? '') == $class['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($class['class_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="Active" <?php echo (($edit_student['status'] ?? 'Active') === 'Active') ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?php echo (($edit_student['status'] ?? '') === 'Inactive') ? 'selected' : ''; ?>>Inactive</option>
                            <option value="Graduated" <?php echo (($edit_student['status'] ?? '') === 'Graduated') ? 'selected' : ''; ?>>Graduated</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address"><?php echo htmlspecialchars($edit_student['address'] ?? ''); ?></textarea>
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $edit_student ? 'Update Student' : 'Add Student'; ?></button>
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
                        <th>Class</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                    <tr><td colspan="7" style="text-align:center;color:#888;">No students found. Click "Add Student" to get started.</td></tr>
                    <?php else: ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?php echo $s['id']; ?></td>
                        <td><?php echo htmlspecialchars($s['first_name'] . ' ' . $s['last_name']); ?></td>
                        <td><?php echo htmlspecialchars($s['email']); ?></td>
                        <td><?php echo htmlspecialchars($s['phone'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($s['class_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($s['status']); ?></td>
                        <td>
                            <a href="?edit=<?php echo $s['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                            <a href="?delete=<?php echo $s['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a>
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
