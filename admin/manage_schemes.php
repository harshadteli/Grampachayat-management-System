<?php
require_once '../config/config.php';
check_admin();

$success = '';
$error = '';

// Handle scheme actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        
        if ($action === 'add') {
            $scheme_name_mr = sanitize_input($_POST['scheme_name_mr']);
            $scheme_name_en = sanitize_input($_POST['scheme_name_en']);
            $description_mr = sanitize_input($_POST['description_mr']);
            $description_en = sanitize_input($_POST['description_en']);
            $eligibility_criteria = sanitize_input($_POST['eligibility_criteria']);
            $benefits = sanitize_input($_POST['benefits']);
            $required_documents = sanitize_input($_POST['required_documents']);
            $status = sanitize_input($_POST['status']);
            
            $query = "INSERT INTO schemes (scheme_name_mr, scheme_name_en, description_mr, description_en, 
                      eligibility_criteria, benefits, required_documents, status) 
                      VALUES ('$scheme_name_mr', '$scheme_name_en', '$description_mr', '$description_en', 
                      '$eligibility_criteria', '$benefits', '$required_documents', '$status')";
            
            if (mysqli_query($conn, $query)) {
                $success = 'Scheme added successfully!';
            } else {
                $error = 'Error adding scheme: ' . mysqli_error($conn);
            }
        } elseif ($action === 'edit') {
            $id = (int)$_POST['id'];
            $scheme_name_mr = sanitize_input($_POST['scheme_name_mr']);
            $scheme_name_en = sanitize_input($_POST['scheme_name_en']);
            $description_mr = sanitize_input($_POST['description_mr']);
            $description_en = sanitize_input($_POST['description_en']);
            $eligibility_criteria = sanitize_input($_POST['eligibility_criteria']);
            $benefits = sanitize_input($_POST['benefits']);
            $required_documents = sanitize_input($_POST['required_documents']);
            $status = sanitize_input($_POST['status']);
            
            $query = "UPDATE schemes SET 
                      scheme_name_mr = '$scheme_name_mr',
                      scheme_name_en = '$scheme_name_en',
                      description_mr = '$description_mr',
                      description_en = '$description_en',
                      eligibility_criteria = '$eligibility_criteria',
                      benefits = '$benefits',
                      required_documents = '$required_documents',
                      status = '$status'
                      WHERE id = $id";
            
            if (mysqli_query($conn, $query)) {
                $success = 'Scheme updated successfully!';
            } else {
                $error = 'Error updating scheme: ' . mysqli_error($conn);
            }
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            $query = "DELETE FROM schemes WHERE id = $id";
            
            if (mysqli_query($conn, $query)) {
                $success = 'Scheme deleted successfully!';
            } else {
                $error = 'Error deleting scheme: ' . mysqli_error($conn);
            }
        }
    }
}

// Fetch all schemes
$schemes_query = "SELECT * FROM schemes ORDER BY created_at DESC";
$schemes_result = mysqli_query($conn, $schemes_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schemes - Admin Panel</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Schemes</h1>
            <div class="user-info">
                <span>Welcome, <?php echo $_SESSION['user_name']; ?></span>
                <a href="../pages/logout.php" class="btn btn-sm btn-outline">Logout</a>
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
                    <h2>Add New Scheme</h2>
                </div>
                <div class="card-body">
                    <form method="POST" class="scheme-form">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Scheme Name (Marathi) *</label>
                                <input type="text" name="scheme_name_mr" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Scheme Name (English) *</label>
                                <input type="text" name="scheme_name_en" class="form-control" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Description (Marathi) *</label>
                                <textarea name="description_mr" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Description (English) *</label>
                                <textarea name="description_en" class="form-control" rows="3" required></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Eligibility Criteria *</label>
                            <textarea name="eligibility_criteria" class="form-control" rows="3" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Benefits *</label>
                            <textarea name="benefits" class="form-control" rows="3" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label>Required Documents *</label>
                            <input type="text" name="required_documents" class="form-control" 
                                   placeholder="e.g., Aadhar Card, Income Certificate, Ration Card" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Status *</label>
                            <select name="status" class="form-control" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Scheme
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2>All Schemes</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Scheme Name</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($schemes_result && mysqli_num_rows($schemes_result) > 0): ?>
                                    <?php while ($scheme = mysqli_fetch_assoc($schemes_result)): ?>
                                    <tr>
                                        <td><?php echo $scheme['id']; ?></td>
                                        <td>
                                            <strong><?php echo $scheme['scheme_name_mr']; ?></strong><br>
                                            <small><?php echo $scheme['scheme_name_en']; ?></small>
                                        </td>
                                        <td><?php echo substr($scheme['description_en'], 0, 100) . '...'; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $scheme['status']; ?>">
                                                <?php echo ucfirst($scheme['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($scheme['created_at'])); ?></td>
                                        <td>
                                            <button onclick="editScheme(<?php echo $scheme['id']; ?>)" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button onclick="deleteScheme(<?php echo $scheme['id']; ?>)" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center;">No schemes found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    <script>
    function deleteScheme(id) {
        if (confirm('Are you sure you want to delete this scheme?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="${id}">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
    </script>
    
</body>
</html>
