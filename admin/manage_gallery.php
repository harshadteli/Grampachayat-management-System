<?php
require_once '../config/config.php';
check_admin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $title_mr = sanitize_input($_POST['title_mr']);
        $title_en = sanitize_input($_POST['title_en']);
        $category = sanitize_input($_POST['category']);
        $uploaded_by = $_SESSION['user_id'];
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $upload = upload_file($_FILES['image'], 'gallery');
            if ($upload['success']) {
                $image_path = $upload['filename'];
                $query = "INSERT INTO gallery (title_mr, title_en, image_path, category, uploaded_by) 
                          VALUES ('$title_mr', '$title_en', '$image_path', '$category', $uploaded_by)";
                
                if (mysqli_query($conn, $query)) {
                    $success = 'Image uploaded successfully!';
                } else {
                    $error = 'Database error: ' . mysqli_error($conn);
                }
            } else {
                $error = $upload['message'];
            }
        } else {
            $error = 'Please select an image to upload';
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        // Ideally should delete file from server too
        $query = "DELETE FROM gallery WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            $success = 'Image deleted successfully!';
        }
    }
}

$result = mysqli_query($conn, "SELECT * FROM gallery ORDER BY uploaded_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .gallery-item {
            background: white;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            position: relative;
        }
        .gallery-img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .gallery-info {
            padding: 1rem;
        }
        .gallery-actions {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: rgba(255,255,255,0.9);
            border-radius: 0.25rem;
            padding: 0.25rem;
        }
    </style>
</head>
<body>
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Gallery</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['user_name']; ?></span>
            </div>
        </div>
        
        <div class="content-wrapper">
            
            <?php if ($success): echo "<div class='alert alert-success'>$success</div>"; endif; ?>
            <?php if ($error): echo "<div class='alert alert-danger'>$error</div>"; endif; ?>
            
            <div class="card">
                <div class="card-header">
                    <h2>Upload New Image</h2>
                </div>
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Title (Marathi)</label>
                                <input type="text" name="title_mr" class="form-control" placeholder="उदा. ग्रामसाभा">
                            </div>
                            <div class="form-group">
                                <label>Title (English)</label>
                                <input type="text" name="title_en" class="form-control" placeholder="e.g. Gramsabha">
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Category</label>
                                <select name="category" class="form-control">
                                    <option value="Events">Events</option>
                                    <option value="Development">Development</option>
                                    <option value="Culture">Culture</option>
                                    <option value="Nature">Nature</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Image *</label>
                                <input type="file" name="image" class="form-control" required accept="image/*">
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">Upload Image</button>
                    </form>
                </div>
            </div>
            
            <div class="card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2>Gallery Images</h2>
                </div>
                <div class="card-body">
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <div class="gallery-grid">
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <div class="gallery-item">
                                <img src="<?php echo filter_var($row['image_path'], FILTER_VALIDATE_URL) ? $row['image_path'] : '../uploads/'.$row['image_path']; ?>" 
                                     class="gallery-img" alt="Gallery Image">
                                <div class="gallery-actions">
                                    <form method="POST" onsubmit="return confirm('Delete this image?');">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                <div class="gallery-info">
                                    <strong><?php echo $row['title_en'] ?: 'Untitled'; ?></strong><br>
                                    <small class="text-muted"><?php echo $row['category']; ?></small>
                                </div>
                            </div>
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center" style="padding: 2rem;">No images found in gallery.</p>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>
