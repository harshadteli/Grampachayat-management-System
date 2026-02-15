<?php
require_once '../config/config.php';
check_admin();

$success = '';
$error = '';

// Handle application updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_status') {
        $id = (int)$_POST['id'];
        $status = sanitize_input($_POST['status']);
        $admin_remarks = sanitize_input($_POST['admin_remarks']);
        $processed_at = ($status !== 'pending') ? date('Y-m-d H:i:s') : NULL;
        
        $query = "UPDATE scheme_applications SET 
                  application_status = '$status', 
                  admin_remarks = '$admin_remarks',
                  processed_at = " . ($processed_at ? "'$processed_at'" : "NULL") . "
                  WHERE id = $id";
        
        if (mysqli_query($conn, $query)) {
            $success = 'Application status updated successfully!';
        } else {
            $error = 'Error updating application: ' . mysqli_error($conn);
        }
    }
}

// Fetch all applications
$query = "SELECT sa.*, s.scheme_name_en, u.full_name, u.email, u.phone 
          FROM scheme_applications sa 
          JOIN schemes s ON sa.scheme_id = s.id 
          JOIN citizens c ON sa.citizen_id = c.id 
          JOIN users u ON c.user_id = u.id 
          ORDER BY sa.applied_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Applications - Admin Panel</title>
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
            max-width: 700px;
            max-height: 90vh;
            overflow-y: auto;
        }
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .detail-item label {
            font-weight: 600;
            color: #64748b;
            font-size: 0.875rem;
            display: block;
        }
        .detail-item p {
            margin: 0.25rem 0 0;
            color: #1e293b;
        }
    </style>
</head>
<body>
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Scheme Applications</h1>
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
                    <h2>Received Applications</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>App No</th>
                                    <th>Applicant</th>
                                    <th>Scheme</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && mysqli_num_rows($result) > 0): ?>
                                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?php echo $row['application_number']; ?></td>
                                        <td>
                                            <?php echo $row['full_name']; ?><br>
                                            <small><?php echo $row['phone']; ?></small>
                                        </td>
                                        <td><?php echo $row['scheme_name_en']; ?></td>
                                        <td><?php echo date('d M Y', strtotime($row['applied_at'])); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $row['application_status']; ?>">
                                                <?php echo ucfirst($row['application_status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button onclick='openAppModal(<?php echo json_encode($row); ?>)' 
                                                    class="btn btn-sm btn-primary">
                                                Review
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center">No applications received</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    <!-- Application Modal -->
    <div id="appModal" class="modal">
        <div class="modal-content">
            <h2 style="margin-bottom: 1.5rem;">Application Review</h2>
            
            <div class="detail-grid">
                <div class="detail-item">
                    <label>Application Number</label>
                    <p id="modalAppNo"></p>
                </div>
                <div class="detail-item">
                    <label>Scheme Name</label>
                    <p id="modalScheme"></p>
                </div>
                <div class="detail-item">
                    <label>Applicant Name</label>
                    <p id="modalName"></p>
                </div>
                <div class="detail-item">
                    <label>Contact Info</label>
                    <p id="modalContact"></p>
                </div>
                <div class="detail-item">
                    <label>Annual Income</label>
                    <p id="modalIncome"></p>
                </div>
                <div class="detail-item">
                    <label>Bank Account</label>
                    <p id="modalBank"></p>
                </div>
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="font-weight: 600; color: #64748b;">Uploaded Documents</label>
                <div id="modalDocs" style="margin-top: 0.5rem;"></div>
            </div>
            
            <form method="POST" style="border-top: 1px solid #eee; padding-top: 1.5rem;">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="id" id="formId">
                
                <div class="form-group">
                    <label>Update Status</label>
                    <select name="status" id="modalStatus" class="form-control">
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Remarks / Reason</label>
                    <textarea name="admin_remarks" id="modalRemarks" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-actions" style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary">Update Status</button>
                    <button type="button" onclick="closeModal()" class="btn btn-outline">Close</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
    const modal = document.getElementById('appModal');
    
    function openAppModal(data) {
        document.getElementById('formId').value = data.id;
        document.getElementById('modalAppNo').textContent = data.application_number;
        document.getElementById('modalScheme').textContent = data.scheme_name_en;
        document.getElementById('modalName').textContent = data.full_name;
        document.getElementById('modalContact').textContent = `${data.email} | ${data.phone}`;
        document.getElementById('modalIncome').textContent = `₹ ${data.annual_income}`;
        document.getElementById('modalBank').textContent = `${data.bank_account} (${data.ifsc_code})`;
        
        document.getElementById('modalStatus').value = data.application_status;
        document.getElementById('modalRemarks').value = data.admin_remarks || '';
        
        // Handle documents
        const docDiv = document.getElementById('modalDocs');
        if (data.documents) {
            docDiv.innerHTML = `<a href="../uploads/${data.documents}" target="_blank" class="btn btn-sm btn-outline">
                                <i class="fas fa-file-download"></i> View Document
                                </a>`;
        } else {
            docDiv.innerHTML = '<span class="text-muted">No documents uploaded</span>';
        }
        
        modal.classList.add('active');
    }
    
    function closeModal() {
        modal.classList.remove('active');
    }
    
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
    </script>
    
</body>
</html>
