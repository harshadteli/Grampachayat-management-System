<?php
require_once '../config/config.php';
check_admin();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'delete') {
        $id = (int)$_POST['id'];
        
        // Check if citizen has associated data or delete cascade will handle it?
        // Database schema has ON DELETE CASCADE for foreign keys, so simple delete works.
        $query = "DELETE FROM citizens WHERE id = $id";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Citizen deleted successfully!';
        } else {
            $error = 'Error deleting citizen: ' . mysqli_error($conn);
        }
    }
}

// Search logic
$search = isset($_GET['search']) ? sanitize_input($_GET['search']) : '';
$where = '';
if ($search) {
    $where = "WHERE c.aadhar_number LIKE '%$search%' OR u.full_name LIKE '%$search%' OR u.phone LIKE '%$search%'";
}

$query = "SELECT c.*, u.full_name, u.email, u.phone, u.status as user_status 
          FROM citizens c 
          JOIN users u ON c.user_id = u.id 
          $where 
          ORDER BY c.created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Citizens - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Citizens</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['user_name']; ?></span>
            </div>
        </div>
        
        <div class="content-wrapper">
            
            <?php if ($success): echo "<div class='alert alert-success'>$success</div>"; endif; ?>
            <?php if ($error): echo "<div class='alert alert-danger'>$error</div>"; endif; ?>
            
            <div class="card">
                <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                    <h2>Registered Citizens</h2>
                    <form method="GET" style="display: flex; gap: 0.5rem;">
                        <input type="text" name="search" class="form-control" placeholder="Search name, phone..." value="<?php echo $search; ?>">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Contact</th>
                                    <th>Aadhar</th>
                                    <th>Village Section</th>
                                    <th>Joined</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td>
                                            <strong><?php echo $row['full_name']; ?></strong><br>
                                            <small class="text-muted"><?php echo ucfirst($row['gender']); ?> | <?php echo $row['occupation']; ?></small>
                                        </td>
                                        <td>
                                            <?php echo $row['phone']; ?><br>
                                            <small><?php echo $row['email']; ?></small>
                                        </td>
                                        <td><?php echo $row['aadhar_number']; ?></td>
                                        <td><?php echo $row['village_section']; ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                        <td>
                                            <form method="POST" onsubmit="return confirm('Are you sure? This will delete all complaints and applications for this citizen.');">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" title="Delete Profile">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center">No citizens found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if ($search && mysqli_num_rows($result) == 0): ?>
                        <div class="text-center" style="margin-top: 1rem;">
                            <a href="manage_citizens.php" class="btn btn-outline">Clear Search</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
    </div>
</body>
</html>
