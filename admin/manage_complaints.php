<?php
require_once '../config/config.php';
check_admin();

$success = '';
$error = '';

// Handle complaint updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $id = (int)$_POST['id'];
        $status = sanitize_input($_POST['status']);
        $admin_remarks = sanitize_input($_POST['admin_remarks']);
        $resolved_at = ($status === 'resolved') ? date('Y-m-d H:i:s') : NULL;
        
        $query = "UPDATE complaints SET 
                  status = '$status', 
                  admin_remarks = '$admin_remarks',
                  resolved_at = " . ($resolved_at ? "'$resolved_at'" : "NULL") . "
                  WHERE id = $id";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Complaint status updated successfully!';
        } else {
            $error = 'Error updating complaint: ' . mysqli_error($conn);
        }
    }
}

// Fetch all complaints
$query = "SELECT c.*, ci.user_id, u.full_name, u.phone 
          FROM complaints c 
          JOIN citizens ci ON c.citizen_id = ci.id 
          JOIN users u ON ci.user_id = u.id 
          ORDER BY c.submitted_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1100;
            justify-content: center;
            align-items: center;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .detail-row {
            margin-bottom: 1rem;
            border-bottom: 1px solid #eee;
            padding-bottom: 0.5rem;
        }
        .detail-label {
            font-weight: 600;
            color: #64748b;
            display: block;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Manage Complaints</h1>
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
                    <h2>Citizen Complaints</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Citizen</th>
                                    <th>Subject</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>#<?php echo $row['id']; ?></td>
                                        <td>
                                            <?php echo $row['full_name']; ?><br>
                                            <small><?php echo $row['phone']; ?></small>
                                        </td>
                                        <td><?php echo $row['subject']; ?></td>
                                        <td><?php echo $row['complaint_type']; ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['submitted_at'])); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $row['status']; ?>">
                                                <?php echo ucfirst($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button onclick='openComplaintModal(<?php echo json_encode($row); ?>)' 
                                                    class="btn btn-sm btn-primary">
                                                Process
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center">No complaints found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    <!-- Process Complaint Modal -->
    <div id="complaintModal" class="modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 1.5rem;">Process Complaint #<span id="modalId"></span></h2>
            
            <div class="detail-row">
                <span class="detail-label">Subject</span>
                <p id="modalSubject"></p>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Description</span>
                <p id="modalDescription"></p>
            </div>
            
            <div class="detail-row">
                <span class="detail-label">Location</span>
                <p id="modalLocation"></p>
            </div>
            
            <form method="POST">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="id" id="formId">
                
                <div class="form-group">
                    <label>Update Status</label>
                    <select name="status" id="modalStatus" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="in_progress">In Progress</option>
                        <option value="resolved">Resolved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Admin Remarks</label>
                    <textarea name="admin_remarks" id="modalRemarks" class="form-control" rows="3" placeholder="Enter remarks..."></textarea>
                </div>
                
                <div class="form-actions" style="margin-top: 1.5rem; display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Update Status</button>
                    <button type="button" onclick="closeModal()" class="btn btn-outline">Close</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
    const modal = document.getElementById('complaintModal');
    
    function openComplaintModal(data) {
        document.getElementById('modalId').textContent = data.id;
        document.getElementById('formId').value = data.id;
        document.getElementById('modalSubject').textContent = data.subject;
        document.getElementById('modalDescription').textContent = data.description;
        document.getElementById('modalLocation').textContent = data.location || 'N/A';
        document.getElementById('modalStatus').value = data.status;
        document.getElementById('modalRemarks').value = data.admin_remarks || '';
        
        modal.classList.add('active');
    }
    
    function closeModal() {
        modal.classList.remove('active');
    }
    
    // Close on click outside
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
    </script>
    
</body>
</html>
