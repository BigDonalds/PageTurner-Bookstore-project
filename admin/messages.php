<?php
$pageTitle = 'Messages';

// Start session and load required files before header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pdo = getDBConnection();

// Handle mark as read
if (isset($_GET['mark_read']) && $pdo) {
    $pdo->prepare("UPDATE contact_messages SET is_read = TRUE WHERE message_id = ?")->execute([$_GET['mark_read']]);
    header('Location: messages.php');
    exit;
}

// Get single message detail view
$viewMessage = null;
if (isset($_GET['view']) && $pdo) {
    $stmt = $pdo->prepare("SELECT * FROM contact_messages WHERE message_id = ?");
    $stmt->execute([$_GET['view']]);
    $viewMessage = $stmt->fetch();
}

$messages = $pdo ? $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll() : [];

require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-layout">
    <div class="admin-sidebar"><?php include 'sidebar.php'; ?></div>
    <div class="admin-content">
        <h2>Contact Messages</h2>
        
        <?php if ($viewMessage): ?>
            <!-- Full Message View -->
            <div class="card" style="padding: 30px; margin-bottom: 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3 style="margin: 0;">Message from <?php echo htmlspecialchars($viewMessage['name']); ?></h3>
                    <a href="messages.php" class="btn btn-sm btn-secondary">&larr; Back to Messages</a>
                </div>
                <table style="width: 100%; margin-bottom: 20px;">
                    <tr><td style="font-weight: 700; width: 120px;">From:</td><td><?php echo htmlspecialchars($viewMessage['name']); ?></td></tr>
                    <tr><td style="font-weight: 700;">Email:</td><td><?php echo htmlspecialchars($viewMessage['email']); ?></td></tr>
                    <tr><td style="font-weight: 700;">Subject:</td><td><?php echo htmlspecialchars($viewMessage['subject'] ?? 'N/A'); ?></td></tr>
                    <tr><td style="font-weight: 700;">Date:</td><td><?php echo date('F j, Y g:i A', strtotime($viewMessage['created_at'])); ?></td></tr>
                </table>
                <div style="background: var(--bg-tertiary); padding: 20px; border-radius: 8px; line-height: 1.7;">
                    <?php echo nl2br(htmlspecialchars($viewMessage['message'])); ?>
                </div>
            </div>
            <?php if (!$viewMessage['is_read']): ?>
                <a href="?mark_read=<?php echo $viewMessage['message_id']; ?>" class="btn btn-primary">Mark as Read</a>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if (empty($messages)): ?>
            <p>No messages yet.</p>
        <?php else: ?>
        <div class="table-container">
            <table>
                <thead><tr><th>Date</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Status</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($messages as $msg): ?>
                        <tr style="<?php echo !$msg['is_read'] ? 'font-weight: bold; background: var(--bg-tertiary);' : ''; ?>">
                            <td><?php echo date('M j, Y', strtotime($msg['created_at'])); ?></td>
                            <td><?php echo htmlspecialchars($msg['name']); ?></td>
                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                            <td><?php echo htmlspecialchars($msg['subject'] ?: 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars(substr($msg['message'], 0, 50)) . '...'; ?></td>
                            <td><?php echo $msg['is_read'] ? 'Read' : '<span style="color: #e74c3c;">New</span>'; ?></td>
                            <td>
                                <a href="?view=<?php echo $msg['message_id']; ?>" class="btn btn-sm btn-primary">View</a>
                                <?php if (!$msg['is_read']): ?>
                                    <a href="?mark_read=<?php echo $msg['message_id']; ?>" class="btn btn-sm btn-secondary" style="margin-left: 5px;">Mark Read</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>