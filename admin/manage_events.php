<?php
require_once '../config/config.php';
check_admin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $name_mr = sanitize_input($_POST['event_name_mr']);
        $name_en = sanitize_input($_POST['event_name_en']);
        $desc_mr = sanitize_input($_POST['description_mr']);
        $desc_en = sanitize_input($_POST['description_en']);
        $date = sanitize_input($_POST['event_date']);
        $time = sanitize_input($_POST['event_time']);
        $location = sanitize_input($_POST['location']);
        
        $image = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = upload_file($_FILES['image'], 'events');
            if ($upload['success']) {
                $image = $upload['filename'];
            }
        }
        
        $query = "INSERT INTO events (event_name_mr, event_name_en, description_mr, description_en, event_date, event_time, location, image) 
                  VALUES ('$name_mr', '$name_en', '$desc_mr', '$desc_en', '$date', '$time', '$location', '$image')";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Event added successfully!';
        } else {
            $error = 'Error adding event: ' . mysqli_error($conn);
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        mysqli_query($conn, "DELETE FROM events WHERE id = $id");
        $success = 'Event deleted successfully!';
    }
}

$result = mysqli_query($conn, "SELECT * FROM events ORDER BY event_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Events</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['user_name']; ?></span>
            </div>
        </div>
        
        <div class="content-wrapper">
            
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>Add New Event</h2>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Event Name (Marathi) *</label>
                                <input type="text" name="event_name_mr" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Event Name (English) *</label>
                                <input type="text" name="event_name_en" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Description (Marathi)</label>
                                <textarea name="description_mr" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Description (English)</label>
                                <textarea name="description_en" class="form-control" rows="3"></textarea>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Date *</label>
                                <input type="date" name="event_date" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Time *</label>
                                <input type="time" name="event_time" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Location</label>
                                <input type="text" name="location" class="form-control" placeholder="Village Hall, School, etc.">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Event Image (Optional)</label>
                            <input type="file" name="image" class="form-control">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Add Event</button>
                    </form>
                </div>
            </div>
            
            <div class="card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2>Scheduled Events</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Event Name</th>
                                    <th>Date & Time</th>
                                    <th>Location</th>
                                    <th>Image</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo $row['event_name_mr']; ?></strong><br>
                                            <small><?php echo $row['event_name_en']; ?></small>
                                        </td>
                                        <td>
                                            <?php echo date('d M Y', strtotime($row['event_date'])); ?><br>
                                            <small><?php echo date('h:i A', strtotime($row['event_time'])); ?></small>
                                        </td>
                                        <td><?php echo $row['location']; ?></td>
                                        <td>
                                            <?php if ($row['image']): ?>
                                                <a href="<?php echo filter_var($row['image'], FILTER_VALIDATE_URL) ? $row['image'] : '../uploads/'.$row['image']; ?>" target="_blank">View</a>
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <form method="POST" onsubmit="return confirm('Delete this event?');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="5" class="text-center">No events found</td></tr>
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
