<?php
// admin_dashboard.php
session_start();
require_once 'config.php';

// Handle admin logout - MOVED TO TOP for proper execution
if (isset($_POST['admin_logout']) && isset($_SESSION['admin_logged_in'])) {
    session_destroy();
    header("Location: admin_dashboard.php");
    exit();
}

// Simple admin authentication
$is_admin = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
if (!$is_admin && isset($_POST['admin_login'])) {
    $admin_pass = $_POST['admin_password'] ?? '';
    if ($admin_pass === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        $is_admin = true;
    } else {
        $error = "Invalid admin password";
    }
}

// Handle status updates
if ($is_admin && isset($_POST['update_status'])) {
    $id = intval($_POST['id']);
    $type = $_POST['type'];
    $status = $_POST['status'];
    $table = ($type === 'shs') ? 'shs_clients' : 'college_clients';
    
    $stmt = $conn->prepare("UPDATE $table SET verification_status = ?, admin_notes = ? WHERE id = ?");
    $notes = $_POST['admin_notes'] ?? '';
    $stmt->bind_param("ssi", $status, $notes, $id);
    if ($stmt->execute()) {
        $message = "Status updated successfully!";
    } else {
        $error = "Update failed: " . $conn->error;
    }
}

// Mark message as read
if ($is_admin && isset($_GET['mark_read'])) {
    $message_id = intval($_GET['mark_read']);
    $conn->query("UPDATE messages SET status = 'read' WHERE id = $message_id");
    header("Location: admin_dashboard.php");
    exit();
}

// Delete message
if ($is_admin && isset($_GET['delete_message'])) {
    $message_id = intval($_GET['delete_message']);
    $conn->query("DELETE FROM messages WHERE id = $message_id");
    header("Location: admin_dashboard.php");
    exit();
}

// Fetch all applications with error handling
$shs_applications = [];
$college_applications = [];

$shs_result = $conn->query("SELECT *, 'shs' as type FROM shs_clients ORDER BY id DESC");
if ($shs_result) {
    $shs_applications = $shs_result->fetch_all(MYSQLI_ASSOC);
} else {
    $error = "SHS table not found. Please run the SQL script to create tables.";
}

$college_result = $conn->query("SELECT *, 'college' as type FROM college_clients ORDER BY id DESC");
if ($college_result) {
    $college_applications = $college_result->fetch_all(MYSQLI_ASSOC);
} else {
    $error = "College table not found. Please run the SQL script to create tables.";
}

// Fetch messages for mailbox
$messages = [];
$messages_result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
if ($messages_result) {
    $messages = $messages_result->fetch_all(MYSQLI_ASSOC);
}

// Get unread message count
$unread_count = 0;
$unread_result = $conn->query("SELECT COUNT(*) as count FROM messages WHERE status = 'unread'");
if ($unread_result) {
    $unread_count = $unread_result->fetch_assoc()['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Application Management</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="admin_style.css">
    <style>
        /* Additional inline styles for better design */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card i {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .stat-card h3 {
            font-size: 36px;
            color: #333;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #666;
            font-size: 14px;
        }
        
        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filter-btn {
            padding: 8px 20px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .filter-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: transparent;
        }
        
        .search-bar {
            margin-bottom: 20px;
        }
        
        .search-bar input {
            width: 100%;
            padding: 12px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        
        .search-bar input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
        }
        
        /* Floating Mailbox Styles */
        .floating-mailbox {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .mailbox-trigger {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(102,126,234,0.4);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .mailbox-trigger:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(102,126,234,0.5);
        }
        
        .mailbox-trigger i {
            font-size: 28px;
            color: white;
        }
        
        .unread-badge-popup {
            position: absolute;
            top: -5px;
            right: -5px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: bold;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        
        /* Mailbox Popup */
        .mailbox-popup {
            position: fixed;
            top: 90px;
            right: 20px;
            width: 400px;
            max-height: 500px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            z-index: 999;
            display: none;
            overflow: hidden;
            animation: slideInRight 0.3s ease;
        }
        
        .mailbox-popup.show {
            display: block;
        }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .mailbox-popup-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .mailbox-popup-header h3 {
            margin: 0;
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .close-popup {
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .close-popup:hover {
            background: rgba(255,255,255,0.3);
            transform: rotate(90deg);
        }
        
        .mailbox-popup-messages {
            max-height: 400px;
            overflow-y: auto;
            padding: 15px;
        }
        
        .popup-message {
            background: #f9fafb;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 12px;
            border-left: 3px solid #667eea;
            transition: all 0.3s ease;
        }
        
        .popup-message.unread {
            background: #eff6ff;
            border-left-color: #3b82f6;
        }
        
        .popup-message:hover {
            transform: translateX(-5px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .popup-message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 8px;
            flex-wrap: wrap;
        }
        
        .popup-message-sender {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        .popup-message-date {
            font-size: 10px;
            color: #9ca3af;
        }
        
        .popup-message-preview {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
            line-height: 1.4;
        }
        
        .popup-message-actions {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }
        
        .popup-action-btn {
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            transition: all 0.2s;
        }
        
        .popup-read-btn {
            background: #10b981;
            color: white;
        }
        
        .popup-read-btn:hover {
            background: #059669;
        }
        
        .popup-delete-btn {
            background: #ef4444;
            color: white;
        }
        
        .popup-delete-btn:hover {
            background: #dc2626;
        }
        
        .popup-view-all {
            display: block;
            text-align: center;
            padding: 12px;
            background: #f3f4f6;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }
        
        .popup-view-all:hover {
            background: #e5e7eb;
        }
        
        .empty-popup-messages {
            text-align: center;
            padding: 40px 20px;
            color: #9ca3af;
        }
        
        .empty-popup-messages i {
            font-size: 48px;
            margin-bottom: 10px;
        }
        
        /* Overlay */
        .mailbox-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 998;
            display: none;
        }
        
        .mailbox-overlay.show {
            display: block;
        }
        
        @media (max-width: 768px) {
            .mailbox-popup {
                width: calc(100% - 40px);
                right: 20px;
                left: 20px;
                top: 80px;
            }
        }
    </style>
</head>
<body>
<?php if (!$is_admin): ?>
    <div class="login-form">
        <h2>🔐 Admin Login</h2>
        <?php if (isset($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
        <form method="POST">
            <input type="password" name="admin_password" placeholder="Enter Admin Password" required>
            <button type="submit" name="admin_login">Login to Dashboard</button>
        </form>
        <p style="margin-top: 15px; font-size: 12px; color: #888;">Default password: admin123</p>
    </div>
<?php else: ?>
    <!-- Floating Mailbox -->
    <div class="floating-mailbox">
        <div class="mailbox-trigger" id="mailboxTrigger">
            <i class='bx bx-envelope'></i>
            <?php if ($unread_count > 0): ?>
                <span class="unread-badge-popup"><?= $unread_count > 9 ? '9+' : $unread_count ?></span>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Mailbox Popup -->
    <div class="mailbox-overlay" id="mailboxOverlay"></div>
    <div class="mailbox-popup" id="mailboxPopup">
        <div class="mailbox-popup-header">
            <h3>
                <i class='bx bx-envelope'></i> 
                Messages 
                <?php if ($unread_count > 0): ?>
                    <span style="background: rgba(255,255,255,0.2); padding: 2px 8px; border-radius: 20px; font-size: 12px;"><?= $unread_count ?> new</span>
                <?php endif; ?>
            </h3>
            <button class="close-popup" id="closePopup">×</button>
        </div>
        <div class="mailbox-popup-messages">
            <?php if (count($messages) > 0): ?>
                <?php 
                $display_messages = array_slice($messages, 0, 5);
                foreach ($display_messages as $msg): 
                ?>
                    <div class="popup-message <?= $msg['status'] === 'unread' ? 'unread' : '' ?>">
                        <div class="popup-message-header">
                            <div class="popup-message-sender">
                                <i class='bx bx-user-circle'></i> <?= htmlspecialchars($msg['name']) ?>
                            </div>
                            <div class="popup-message-date">
                                <?= date('M d, h:i A', strtotime($msg['created_at'])) ?>
                            </div>
                        </div>
                        <div class="popup-message-preview">
                            <?= strlen($msg['message']) > 80 ? substr(htmlspecialchars($msg['message']), 0, 80) . '...' : htmlspecialchars($msg['message']) ?>
                        </div>
                        <div class="popup-message-actions">
                            <?php if ($msg['status'] === 'unread'): ?>
                                <a href="?mark_read=<?= $msg['id'] ?>" class="popup-action-btn popup-read-btn">
                                    <i class='bx bx-check-double'></i> Mark Read
                                </a>
                            <?php endif; ?>
                            <a href="?delete_message=<?= $msg['id'] ?>" class="popup-action-btn popup-delete-btn" onclick="return confirm('Delete this message?')">
                                <i class='bx bx-trash'></i> Delete
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (count($messages) > 5): ?>
                    <a href="#" class="popup-view-all" onclick="scrollToMailbox(); return false;">
                        View all <?= count($messages) ?> messages →
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-popup-messages">
                    <i class='bx bx-envelope-open'></i>
                    <p>No messages yet</p>
                    <p style="font-size: 11px; margin-top: 5px;">Messages will appear here</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="admin-header">
        <h1><i class='bx bxs-dashboard'></i> Application Management Dashboard</h1>
        <form method="POST" style="margin: 0;">
            <button type="submit" name="admin_logout" class="logout-btn"><i class='bx bx-log-out'></i> Logout</button>
        </form>
    </div>
    
    <div class="container">
        <?php if (isset($message)) echo "<div class='alert alert-success'>$message</div>"; ?>
        <?php if (isset($error)) echo "<div class='alert alert-error'>$error</div>"; ?>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class='bx bxs-graduation'></i>
                <h3><?= count($shs_applications) ?></h3>
                <p>SHS Applications</p>
            </div>
            <div class="stat-card">
                <i class='bx bxs-building'></i>
                <h3><?= count($college_applications) ?></h3>
                <p>College Applications</p>
            </div>
            <div class="stat-card">
                <i class='bx bx-envelope'></i>
                <h3><?= $unread_count ?></h3>
                <p>Unread Messages</p>
            </div>
            <div class="stat-card">
                <i class='bx bxs-check-circle'></i>
                <h3>
                    <?php 
                        $approved = 0;
                        foreach($shs_applications as $app) {
                            if($app['verification_status'] == 'approved') $approved++;
                        }
                        foreach($college_applications as $app) {
                            if($app['verification_status'] == 'approved') $approved++;
                        }
                        echo $approved;
                    ?>
                </h3>
                <p>Approved Applications</p>
            </div>
        </div>
        
        <!-- Search and Filters -->
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="🔍 Search by name, email, or course..." onkeyup="filterApplications()">
        </div>
        
        <!-- SHS Applications Section -->
        <div class="section">
            <h2 class="section-title"><i class='bx bxs-graduation'></i> Senior High School Applications <span style="font-size: 14px; background: #667eea20; padding: 4px 12px; border-radius: 20px;"><?= count($shs_applications) ?> total</span></h2>
            <div class="applications-grid" id="shsGrid">
                <?php if (count($shs_applications) > 0): ?>
                    <?php foreach ($shs_applications as $index => $app): ?>
                        <?php $status = $app['verification_status'] ?? 'pending'; ?>
                        <div class="app-card" data-name="<?= strtolower(htmlspecialchars($app['name'])) ?>" data-email="<?= strtolower(htmlspecialchars($app['email'])) ?>" data-course="<?= strtolower(htmlspecialchars($app['strand'])) ?>">
                            <div class="card-header">
                                <h3><?= htmlspecialchars($app['name']) ?></h3>
                                <span class="status-badge status-<?= $status === 'approved' ? 'approved' : ($status === 'denied' ? 'denied' : 'pending') ?>">
                                    <?= $status === 'pending' ? '⏳ On Process' : ($status === 'approved' ? '✅ Approved' : '❌ Denied') ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-book-open'></i> Strand:</span>
                                    <span class="info-value"><?= htmlspecialchars($app['strand']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-calendar'></i> Grade:</span>
                                    <span class="info-value">Grade <?= htmlspecialchars($app['grade']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-envelope'></i> Email:</span>
                                    <span class="info-value"><?= htmlspecialchars($app['email']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-phone'></i> Phone:</span>
                                    <span class="info-value"><?= htmlspecialchars($app['phone']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-time'></i> Applied:</span>
                                    <span class="info-value"><?= date('M d, Y', strtotime($app['created_at'] ?? 'now')) ?></span>
                                </div>
                                
                                <?php if (!empty($app['admin_notes'])): ?>
                                <div class="admin-notes">
                                    <strong>📝 Admin Notes:</strong><br>
                                    <?= nl2br(htmlspecialchars($app['admin_notes'])) ?>
                                </div>
                                <?php endif; ?>
                                
                                <form method="POST" class="status-form">
                                    <input type="hidden" name="id" value="<?= $app['id'] ?>">
                                    <input type="hidden" name="type" value="shs">
                                    <select name="status" class="status-select">
                                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>⏳ On Process</option>
                                        <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>✅ Approved</option>
                                        <option value="denied" <?= $status === 'denied' ? 'selected' : '' ?>>❌ Denied</option>
                                    </select>
                                    <input type="text" name="admin_notes" placeholder="Add notes..." value="<?= htmlspecialchars($app['admin_notes'] ?? '') ?>">
                                    <button type="submit" name="update_status" class="update-btn"><i class='bx bx-save'></i> Update</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #888; grid-column: 1/-1; text-align: center; padding: 40px;">📭 No SHS applications yet.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- College Applications Section -->
        <div class="section">
            <h2 class="section-title"><i class='bx bxs-building'></i> College Applications <span style="font-size: 14px; background: #667eea20; padding: 4px 12px; border-radius: 20px;"><?= count($college_applications) ?> total</span></h2>
            <div class="applications-grid" id="collegeGrid">
                <?php if (count($college_applications) > 0): ?>
                    <?php foreach ($college_applications as $index => $app): ?>
                        <?php $status = $app['verification_status'] ?? 'pending'; ?>
                        <div class="app-card" data-name="<?= strtolower(htmlspecialchars($app['name'])) ?>" data-email="<?= strtolower(htmlspecialchars($app['email'])) ?>" data-course="<?= strtolower(htmlspecialchars($app['course'])) ?>">
                            <div class="card-header">
                                <h3><?= htmlspecialchars($app['name']) ?></h3>
                                <span class="status-badge status-<?= $status === 'approved' ? 'approved' : ($status === 'denied' ? 'denied' : 'pending') ?>">
                                    <?= $status === 'pending' ? '⏳ On Process' : ($status === 'approved' ? '✅ Approved' : '❌ Denied') ?>
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-book'></i> Course:</span>
                                    <span class="info-value"><?= htmlspecialchars($app['course']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-calendar'></i> Year:</span>
                                    <span class="info-value"><?= htmlspecialchars($app['year']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-envelope'></i> Email:</span>
                                    <span class="info-value"><?= htmlspecialchars($app['email']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-phone'></i> Phone:</span>
                                    <span class="info-value"><?= htmlspecialchars($app['phone']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label"><i class='bx bx-time'></i> Applied:</span>
                                    <span class="info-value"><?= date('M d, Y', strtotime($app['created_at'] ?? 'now')) ?></span>
                                </div>
                                
                                <?php if (!empty($app['admin_notes'])): ?>
                                <div class="admin-notes">
                                    <strong>📝 Admin Notes:</strong><br>
                                    <?= nl2br(htmlspecialchars($app['admin_notes'])) ?>
                                </div>
                                <?php endif; ?>
                                
                                <form method="POST" class="status-form">
                                    <input type="hidden" name="id" value="<?= $app['id'] ?>">
                                    <input type="hidden" name="type" value="college">
                                    <select name="status" class="status-select">
                                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>⏳ On Process</option>
                                        <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>✅ Approved</option>
                                        <option value="denied" <?= $status === 'denied' ? 'selected' : '' ?>>❌ Denied</option>
                                    </select>
                                    <input type="text" name="admin_notes" placeholder="Add notes..." value="<?= htmlspecialchars($app['admin_notes'] ?? '') ?>">
                                    <button type="submit" name="update_status" class="update-btn"><i class='bx bx-save'></i> Update</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #888; grid-column: 1/-1; text-align: center; padding: 40px;">📭 No college applications yet.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Full Mailbox Section (hidden initially, for scrolling) -->
        <div id="fullMailboxSection" class="mailbox-section" style="display: none;">
            <div class="mailbox-header">
                <h2 class="section-title">
                    <i class='bx bx-envelope'></i> Full Mailbox 
                    <?php if ($unread_count > 0): ?>
                        <span class="unread-badge"><?= $unread_count ?> unread</span>
                    <?php endif; ?>
                </h2>
            </div>
            
            <div class="messages-grid">
                <?php if (count($messages) > 0): ?>
                    <?php foreach ($messages as $msg): ?>
                        <div class="message-card <?= $msg['status'] === 'unread' ? 'unread' : '' ?>">
                            <div class="message-header">
                                <div class="message-sender">
                                    <h3>
                                        <i class='bx bx-user-circle'></i> <?= htmlspecialchars($msg['name']) ?>
                                    </h3>
                                    <p>
                                        <i class='bx bx-envelope'></i> <?= htmlspecialchars($msg['email']) ?> | 
                                        <i class='bx bx-tag'></i> <?= ucfirst(htmlspecialchars($msg['user_type'])) ?>
                                    </p>
                                </div>
                                <div class="message-date">
                                    <i class='bx bx-calendar'></i> <?= date('M d, Y h:i A', strtotime($msg['created_at'])) ?>
                                </div>
                            </div>
                            <div class="message-content">
                                <strong>Message:</strong><br>
                                <?= nl2br(htmlspecialchars($msg['message'])) ?>
                            </div>
                            <div class="message-actions">
                                <?php if ($msg['status'] === 'unread'): ?>
                                    <a href="?mark_read=<?= $msg['id'] ?>" class="mark-read-btn">
                                        <i class='bx bx-check-double'></i> Mark as Read
                                    </a>
                                <?php endif; ?>
                                <a href="?delete_message=<?= $msg['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this message?')">
                                    <i class='bx bx-trash'></i> Delete
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-messages">
                        <i class='bx bx-envelope-open' style="font-size: 48px; color: #ccc;"></i>
                        <p>No messages yet.</p>
                        <p style="font-size: 12px; margin-top: 10px;">Messages from the contact form will appear here.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        // Search and filter functionality
        function filterApplications() {
            let searchTerm = document.getElementById('searchInput').value.toLowerCase();
            
            // Filter SHS applications
            let shsCards = document.querySelectorAll('#shsGrid .app-card');
            shsCards.forEach(card => {
                let name = card.getAttribute('data-name') || '';
                let email = card.getAttribute('data-email') || '';
                let course = card.getAttribute('data-course') || '';
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || course.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Filter College applications
            let collegeCards = document.querySelectorAll('#collegeGrid .app-card');
            collegeCards.forEach(card => {
                let name = card.getAttribute('data-name') || '';
                let email = card.getAttribute('data-email') || '';
                let course = card.getAttribute('data-course') || '';
                
                if (name.includes(searchTerm) || email.includes(searchTerm) || course.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        }
        
        // Mailbox Popup functionality
        const mailboxTrigger = document.getElementById('mailboxTrigger');
        const mailboxPopup = document.getElementById('mailboxPopup');
        const mailboxOverlay = document.getElementById('mailboxOverlay');
        const closePopup = document.getElementById('closePopup');
        
        function openMailbox() {
            mailboxPopup.classList.add('show');
            mailboxOverlay.classList.add('show');
        }
        
        function closeMailbox() {
            mailboxPopup.classList.remove('show');
            mailboxOverlay.classList.remove('show');
        }
        
        mailboxTrigger.addEventListener('click', openMailbox);
        closePopup.addEventListener('click', closeMailbox);
        mailboxOverlay.addEventListener('click', closeMailbox);
        
        // Close popup with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mailboxPopup.classList.contains('show')) {
                closeMailbox();
            }
        });
        
        // Scroll to full mailbox section when "View all" is clicked
        function scrollToMailbox() {
            closeMailbox();
            const fullMailbox = document.getElementById('fullMailboxSection');
            fullMailbox.style.display = 'block';
            fullMailbox.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
        
        // Add animation to cards as they appear
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.app-card, .message-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.05}s`;
            });
        });
        
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 300);
            });
        }, 5000);
    </script>
<?php endif; ?>
</body>
</html>