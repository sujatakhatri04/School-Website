<?php
$page_title = 'Manage Classes';
require_once __DIR__ . '/../includes/admin_header.php';

$action = $_GET['action'] ?? 'list';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $class_name = trim($_POST['class_name'] ?? '');
    $section = trim($_POST['section'] ?? '');
    $teacher_id = $_POST['teacher_id'] ?? '';
    $room_number = trim($_POST['room_number'] ?? '');
    $capacity = (int)($_POST['capacity'] ?? 30);
    $class_id = $_POST['class_id'] ?? '';

    if (empty($class_name)) {
        $error = 'Class name is required.';
    } else {
        try {
            if ($class_id) {
                $stmt = $pdo->prepare("UPDATE classes SET class_name=?, section=?, teacher_id=?, room_number=?, capacity=? WHERE id=?");
                $stmt->execute([$class_name, $section, $teacher_id ?: null, $room_number, $capacity, $class_id]);
                $message = 'Class updated successfully!';
            } else {
                $stmt = $pdo->prepare("INSERT INTO classes (class_name, section, teacher_id, room_number, capacity) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$class_name, $section, $teacher_id ?: null, $room_number, $capacity]);
                $message = 'Class added successfully!';
            }
        } catch(PDOException $e) {
            $error = 'Error: ' . ($e->errorInfo[1] == 1062 ? 'Class name already exists.' : $e->getMessage());
        }
    }
}

if (isset($_GET['delete'])) {
    try {
        $pdo->prepare("DELETE FROM classes WHERE id = ?")->execute([$_GET['delete']]);
        $message = 'Class deleted successfully!';
    } catch(PDOException $e) {
        $error = 'Delete failed. Make sure no students are assigned to this class.';
    }
}

$classes = [];
try {
    $stmt = $pdo->query("
        SELECT c.*, t.first_name, t.last_name, 
               (SELECT COUNT(*) FROM students s WHERE s.class_id = c.id) as student_count
        FROM classes c 
        LEFT JOIN teachers t ON c.teacher_id = t.id 
        ORDER BY c.class_name
    ");
    $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

$teachers = [];
try {
    $teachers = $pdo->query("SELECT id, first_name, last_name FROM teachers WHERE status = 'Active' ORDER BY last_name")->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}

$edit_class = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM classes WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $edit_class = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<div class="container">
    <div class="action-bar">
        <h1>Manage Classes</h1>
        <?php if ($action === 'list'): ?>
            <a href="?action=add" class="btn btn-primary btn-sm">+ Add Class</a>
        <?php else: ?>
            <a href="classes.php" class="btn btn-secondary btn-sm">&larr; Back to List</a>
        <?php endif; ?>
    </div>

    <?php if ($message): ?><div class="alert alert-success"><?php echo $message; ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>

    <?php if ($action === 'add' || $edit_class): ?>
        <div class="card">
            <h2><?php echo $edit_class ? 'Edit Class' : 'Add New Class'; ?></h2>
            <form method="POST" action="">
                <input type="hidden" name="class_id" value="<?php echo $edit_class['id'] ?? ''; ?>">
                <div class="form-row">
                    <div class="form-group">
                        <label>Class Name *</label>
                        <input type="text" name="class_name" value="<?php echo htmlspecialchars($edit_class['class_name'] ?? ''); ?>" required placeholder="e.g. Grade 10">
                    </div>
                    <div class="form-group">
                        <label>Section</label>
                        <input type="text" name="section" value="<?php echo htmlspecialchars($edit_class['section'] ?? ''); ?>" placeholder="e.g. A">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Class Teacher</label>
                        <select name="teacher_id">
                            <option value="">-- Not Assigned --</option>
                            <?php foreach ($teachers as $t): ?>
                            <option value="<?php echo $t['id']; ?>" <?php echo (($edit_class['teacher_id'] ?? '') == $t['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($t['first_name'] . ' ' . $t['last_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Room Number</label>
                        <input type="text" name="room_number" value="<?php echo htmlspecialchars($edit_class['room_number'] ?? ''); ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label>Capacity</label>
                    <input type="number" name="capacity" value="<?php echo $edit_class['capacity'] ?? 30; ?>" min="1" max="60">
                </div>
                <button type="submit" class="btn btn-primary"><?php echo $edit_class ? 'Update Class' : 'Add Class'; ?></button>
            </form>
        </div>
    <?php else: ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Class</th>
                        <th>Section</th>
                        <th>Class Teacher</th>
                        <th>Room</th>
                        <th>Students</th>
                        <th>Capacity</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($classes)): ?>
                    <tr><td colspan="8" style="text-align:center;color:#888;">No classes found.</td></tr>
                    <?php else: ?>
                    <?php foreach ($classes as $c): ?>
                    <tr>
                        <td><?php echo $c['id']; ?></td>
                        <td><?php echo htmlspecialchars($c['class_name']); ?></td>
                        <td><?php echo htmlspecialchars($c['section'] ?? 'N/A'); ?></td>
                        <td><?php echo $c['first_name'] ? htmlspecialchars($c['first_name'] . ' ' . $c['last_name']) : 'Not assigned'; ?></td>
                        <td><?php echo htmlspecialchars($c['room_number'] ?? 'N/A'); ?></td>
                        <td><?php echo $c['student_count']; ?></td>
                        <td><?php echo $c['capacity']; ?></td>
                        <td>
                            <a href="?edit=<?php echo $c['id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                            <a href="?delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a>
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
