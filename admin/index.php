<?php
require_once '../config/config.php';
check_admin();

// Get statistics
$total_citizens_query = "SELECT COUNT(*) as count FROM citizens";
$total_citizens = mysqli_fetch_assoc(mysqli_query($conn, $total_citizens_query))['count'];

$pending_complaints_query = "SELECT COUNT(*) as count FROM complaints WHERE status = 'pending'";
$pending_complaints = mysqli_fetch_assoc(mysqli_query($conn, $pending_complaints_query))['count'];

$active_schemes_query = "SELECT COUNT(*) as count FROM schemes WHERE status = 'active'";
$active_schemes = mysqli_fetch_assoc(mysqli_query($conn, $active_schemes_query))['count'];

$total_applications_query = "SELECT COUNT(*) as count FROM scheme_applications";
$total_applications = mysqli_fetch_assoc(mysqli_query($conn, $total_applications_query))['count'];

// Recent complaints
$recent_complaints_query = "SELECT c.*, ci.user_id, u.full_name 
                            FROM complaints c 
                            JOIN citizens ci ON c.citizen_id = ci.id 
                            JOIN users u ON ci.user_id = u.id 
                            ORDER BY c.submitted_at DESC 
                            LIMIT 10";
$recent_complaints = mysqli_query($conn, $recent_complaints_query);
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>
    
    <?php include 'includes/sidebar.php'; ?>
    
    <div class="main-content">
        <div class="top-bar">
            <h1>Dashboard</h1>
            <div class="user-info">
                <span><?php echo $_SESSION['user_name']; ?></span>
            </div>
        </div>
        
        <div class="content-wrapper">
            <!-- Page Header -->
            <div class="page-header-admin" style="margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; font-weight: 600; color: #1e293b;">Welcome to Admin Dashboard</h2>
                <p style="color: #64748b;">ग्रामपंचायत ठिकपुरली व्यवस्थापन प्रणाली / Grampanchayat Thikpurli Management System</p>
            </div>
            
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?php echo $total_citizens; ?></div>
                    <div class="stat-label">एकूण नागरिक / Total Citizens</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>Active</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?php echo $pending_complaints; ?></div>
                    <div class="stat-label">प्रलंबित तक्रारी / Pending Complaints</div>
                    <div class="stat-change negative">
                        <i class="fas fa-clock"></i>
                        <span>To be resolved</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?php echo $active_schemes; ?></div>
                    <div class="stat-label">सक्रिय योजना / Active Schemes</div>
                    <div class="stat-change positive">
                        <i class="fas fa-check"></i>
                        <span>Available</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                            <i class="fas fa-file-alt"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?php echo $total_applications; ?></div>
                    <div class="stat-label">एकूण अर्ज / Total Applications</div>
                    <div class="stat-change positive">
                        <i class="fas fa-folder-open"></i>
                        <span>Received</span>
                    </div>
                </div>
            </div>
            
            <!-- Recent Complaints Table -->
            <div class="card" style="margin-top: 2rem;">
                <div class="card-header">
                    <h2>Recent Complaints</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Citizen Name</th>
                                    <th>Subject</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($recent_complaints && mysqli_num_rows($recent_complaints) > 0): ?>
                                    <?php while ($complaint = mysqli_fetch_assoc($recent_complaints)): ?>
                                    <tr>
                                        <td><strong>#<?php echo $complaint['id']; ?></strong></td>
                                        <td><?php echo $complaint['full_name']; ?></td>
                                        <td><?php echo substr($complaint['subject'], 0, 40) . '...'; ?></td>
                                        <td><?php echo $complaint['complaint_type']; ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $complaint['status']; ?>">
                                                <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d M Y', strtotime($complaint['submitted_at'])); ?></td>
                                        <td>
                                            <a href="manage_complaints.php" class="btn btn-sm btn-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="7" class="text-center">No recent complaints found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('active');
        }
        
        function searchTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const table = document.getElementById('complaintsTable');
            const tr = table.getElementsByTagName('tr');
            
            for (let i = 1; i < tr.length; i++) {
                const td = tr[i].getElementsByTagName('td');
                let found = false;
                
                for (let j = 0; j < td.length; j++) {
                    if (td[j]) {
                        const txtValue = td[j].textContent || td[j].innerText;
                        if (txtValue.toUpperCase().indexOf(filter) > -1) {
                            found = true;
                            break;
                        }
                    }
                }
                
                tr[i].style.display = found ? '' : 'none';
            }
        }
        
        function viewComplaint(id) {
            alert('View complaint ID: ' + id);
            // Implement modal view functionality
        }
    </script>
    
</body>
</html>
