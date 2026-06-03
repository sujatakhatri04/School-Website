<?php
$page_title = 'Messages';
require_once __DIR__ . '/../includes/admin_header.php';

$message = '';

// Mark as read
if (isset($_GET['read'])) {
    try {
        $pdo->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?")->execute([$_GET['read']]);
        $message = 'Message marked as read.';
    } catch(PDOException $e) {}
}

// Delete message
if (isset($_GET['delete'])) {
    try {
        $pdo->prepare("DELETE FROM contact_messages WHERE id = ?")->execute([$_GET['delete']]);
        $message = 'Message deleted.';
    } catch(PDOException $e) {}
}

$messages = [];
try {
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY is_read ASC, created_at DESC");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {}
?>
<div class="container">
    <h1 style="color:#1a237e;margin-bottom:20px;">Contact Messages</h1>

    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($messages)): ?>
                <tr><td colspan="7" style="text-align:center;color:#888;">No messages yet.</td></tr>
                <?php else: ?>
                <?php foreach ($messages as $m): ?>
                <tr style="<?php echo !$m['is_read'] ? 'font-weight:bold;background:#e8eaf6;' : ''; ?>">
                    <td><?php echo date('M j, Y g:i A', strtotime($m['created_at'])); ?></td>
                    <td><?php echo htmlspecialchars($m['name']); ?></td>
                    <td><a href="mailto:<?php echo htmlspecialchars($m['email']); ?>"><?php echo htmlspecialchars($m['email']); ?></a></td>
                    <td><?php echo htmlspecialchars($m['subject'] ?? 'N/A'); ?></td>
                    <td style="max-width:300px;"><?php echo htmlspecialchars(substr($m['message'], 0, 100)) . (strlen($m['message']) > 100 ? '...' : ''); ?></td>
                    <td><?php echo $m['is_read'] ? 'Read' : 'Unread'; ?></td>
                    <td>
                        <?php if (!$m['is_read']): ?>
                            <a href="?read=<?php echo $m['id']; ?>" class="btn btn-sm btn-edit">Mark Read</a>
                        <?php endif; ?>
                        <a href="?delete=<?php echo $m['id']; ?>" class="btn btn-sm btn-danger delete-btn">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
