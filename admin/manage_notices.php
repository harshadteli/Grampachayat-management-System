<?php
require_once '../config/config.php';
check_admin();

$success = '';
$error = '';

// Handle notice actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $title_mr = sanitize_input($_POST['title_mr']);
        $title_en = sanitize_input($_POST['title_en']);
        $content_mr = sanitize_input($_POST['content_mr']);
        $content_en = sanitize_input($_POST['content_en']);
        $notice_type = sanitize_input($_POST['notice_type']);
        $published_by = $_SESSION['user_id'];
        
        $attachment = '';
        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $upload = upload_file($_FILES['attachment'], 'notices');
            if ($upload['success']) {
                $attachment = $upload['filename'];
            }
        }
        
        $query = "INSERT INTO notices (title_mr, title_en, content_mr, content_en, notice_type, attachment, published_by) 
                  VALUES ('$title_mr', '$title_en', '$content_mr', '$content_en', '$notice_type', '$attachment', $published_by)";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Notice published successfully!';
        } else {
            $error = 'Error publishing notice: ' . mysqli_error($conn);
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        if (mysqli_query($conn, "DELETE FROM notices WHERE id = $id")) {
            $success = 'Notice deleted successfully!';
        }
    } elseif ($_POST['action'] === 'toggle_status') {
        $id = (int)$_POST['id'];
        $status = (int)$_POST['status']; 
        if (mysqli_query($conn, "UPDATE notices SET is_active = $status WHERE id = $id")) {
             // Success handled silently or via reload
        }
    }
}

$result = mysqli_query($conn, "SELECT * FROM notices ORDER BY published_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Notices - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Notices</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['user_name']; ?></span>
            </div>
        </div>
        
        <div class="content-wrapper">
            
            <?php if ($success): echo "<div class='alert alert-success'>$success</div>"; endif; ?>
            <?php if ($error): echo "<div class='alert alert-danger'>$error</div>"; endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>Publish New Notice</h2>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Title (Marathi) *</label>
                                <input type="text" name="title_mr" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Title (English) *</label>
                                <input type="text" name="title_en" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Content (Marathi)</label>
                                <textarea name="content_mr" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Content (English)</label>
                                <textarea name="content_en" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Type</label>
                                <select name="notice_type" class="form-control">
                                    <option value="general">General</option>
                                    <option value="urgent">Urgent</option>
                                    <option value="event">Event</option>
                                    <option value="meeting">Meeting</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Attachment (Optional)</label>
                                <input type="file" name="attachment" class="form-control">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Publish Notice</button>
                    </form>
                </div>
            </div>
            
            <div class="card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2>Published Notices</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Type</th>
                                    <th>Published</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo $row['title_mr']; ?></strong><br>
                                            <small><?php echo $row['title_en']; ?></small>
                                        </td>
                                        <td><span class="status-badge status-<?php echo $row['notice_type']; ?>"><?php echo ucfirst($row['notice_type']); ?></span></td>
                                        <td><?php echo date('d M Y', strtotime($row['published_at'])); ?></td>
                                        <td>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="action" value="toggle_status">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <input type="hidden" name="status" value="<?php echo $row['is_active'] ? '0' : '1'; ?>">
                                                <button type="submit" class="btn btn-sm btn-<?php echo $row['is_active'] ? 'success' : 'secondary'; ?>">
                                                    <?php echo $row['is_active'] ? 'Active' : 'Inactive'; ?>
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="POST" onsubmit="return confirm('Delete this notice?');" style="display:inline;">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center">No notices found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>
