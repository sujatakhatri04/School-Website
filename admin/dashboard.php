<?php
$page_title = 'Dashboard';
require_once __DIR__ . '/../includes/admin_header.php';

$stats = [
    'students' => 0,
    'teachers' => 0,
    'classes' => 0,
    'messages' => 0,
];

try {
    $stats['students'] = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $stats['teachers'] = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
    $stats['classes'] = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
    $stats['messages'] = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();
} catch(PDOException $e) { /* tables may not exist */ }
?>
<div class="container">
    <h1 style="color:#1a237e;margin-bottom:10px;">Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>

    <div class="stats-grid" style="margin-top:30px;">
        <div class="stat-card">
            <div class="number"><?php echo $stats['students']; ?></div>
            <div class="label">Students</div>
            <a href="students.php" class="btn btn-sm btn-edit" style="margin-top:10px;">Manage</a>
        </div>
        <div class="stat-card">
            <div class="number"><?php echo $stats['teachers']; ?></div>
            <div class="label">Teachers</div>
            <a href="teachers.php" class="btn btn-sm btn-edit" style="margin-top:10px;">Manage</a>
        </div>
        <div class="stat-card">
            <div class="number"><?php echo $stats['classes']; ?></div>
            <div class="label">Classes</div>
            <a href="classes.php" class="btn btn-sm btn-edit" style="margin-top:10px;">Manage</a>
        </div>
        <div class="stat-card">
            <div class="number"><?php echo $stats['messages']; ?></div>
            <div class="label">Unread Messages</div>
            <a href="messages.php" class="btn btn-sm btn-edit" style="margin-top:10px;">View</a>
        </div>
    </div>

    <div class="card">
        <h2>Quick Actions</h2>
        <div style="display:flex;gap:10px;flex-wrap:wrap;margin-top:15px;">
            <a href="students.php?action=add" class="btn btn-primary btn-sm">Add Student</a>
            <a href="teachers.php?action=add" class="btn btn-primary btn-sm">Add Teacher</a>
            <a href="classes.php?action=add" class="btn btn-primary btn-sm">Add Class</a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
