<?php
require_once '../config/config.php';
check_login();

// Get citizen info
$user_id = $_SESSION['user_id'];
$citizen = get_citizen_by_user_id($user_id);

// Check if citizen record exists
if (!$citizen) {
    // Redirect to complete profile or show error
    echo '<div style="padding: 2rem; text-align: center;">';
    echo '<h2>Profile Incomplete</h2>';
    echo '<p>Please contact administrator to complete your citizen registration.</p>';
    echo '<a href="../index.php" class="btn btn-primary">Go to Home</a>';
    echo '</div>';
    exit();
}

$citizen_id = $citizen['id'];

// Get citizen's complaints with error handling
$complaints_query = "SELECT * FROM complaints WHERE citizen_id = $citizen_id ORDER BY submitted_at DESC LIMIT 5";
$complaints_result = mysqli_query($conn, $complaints_query);
if (!$complaints_result) {
    $complaints_result = null;
}

// Get citizen's applications with error handling
$applications_query = "SELECT sa.*, s.scheme_name_mr, s.scheme_name_en 
                       FROM scheme_applications sa 
                       JOIN schemes s ON sa.scheme_id = s.id 
                       WHERE sa.citizen_id = $citizen_id 
                       ORDER BY sa.applied_at DESC LIMIT 5";
$applications_result = mysqli_query($conn, $applications_query);
if (!$applications_result) {
    $applications_result = null;
}

// Get counts with error handling
$count_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM complaints WHERE citizen_id = $citizen_id");
$total_complaints = $count_query ? mysqli_fetch_assoc($count_query)['count'] : 0;

$pending_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM complaints WHERE citizen_id = $citizen_id AND status = 'pending'");
$pending_complaints = $pending_query ? mysqli_fetch_assoc($pending_query)['count'] : 0;

$app_count_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM scheme_applications WHERE citizen_id = $citizen_id");
$total_applications = $app_count_query ? mysqli_fetch_assoc($app_count_query)['count'] : 0;

$approved_query = mysqli_query($conn, "SELECT COUNT(*) as count FROM scheme_applications WHERE citizen_id = $citizen_id AND status = 'approved'");
$approved_applications = $approved_query ? mysqli_fetch_assoc($approved_query)['count'] : 0;
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>डॅशबोर्ड / Dashboard - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .dashboard-container {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
            padding: 2rem 0;
        }
        
        .welcome-card {
            background: var(--gradient-primary);
            color: white;
            border-radius: 1.5rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-xl);
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: var(--shadow-md);
            border-left: 4px solid var(--primary);
        }
        
        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .action-btn {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.5rem;
            background: white;
            border-radius: 1rem;
            box-shadow: var(--shadow-md);
            text-decoration: none;
            color: var(--text-primary);
            transition: var(--transition);
        }
        
        .action-btn:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }
        
        .action-icon {
            width: 50px;
            height: 50px;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }
    </style>
</head>
<body>
    
    <?php include '../includes/header.php'; ?>
    
    <div class="dashboard-container">
        <div class="container">
            
            <div class="welcome-card fade-in-up">
                <h1 style="font-size: 2rem; margin-bottom: 0.5rem;">स्वागत आहे, <?php echo $_SESSION['user_name']; ?>!</h1>
                <h2 style="font-size: 1.5rem; opacity: 0.9;">Welcome, <?php echo $_SESSION['user_name']; ?>!</h2>
                <p style="margin-top: 1rem; opacity: 0.9; font-size: 1.125rem;">
                    आपल्या नागरिक डॅशबोर्डवर / Your Citizen Dashboard
                </p>
            </div>
            
            <!-- Statistics -->
            <div class="stats-grid">
                <div class="stat-card fade-in-up">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?php echo $total_complaints; ?></div>
                    <div style="color: var(--text-secondary); margin-top: 0.5rem;">एकूण तक्रारी / Total Complaints</div>
                    <div style="margin-top: 0.5rem; color: var(--text-secondary); font-size: 0.875rem;">
                        <i class="fas fa-clock"></i> <?php echo $pending_complaints; ?> प्रलंबित / Pending
                    </div>
                </div>
                
                <div class="stat-card fade-in-up">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem;">
                            <i class="fas fa-file-alt"></i>
                        </div>
                    </div>
                    <div class="stat-value"><?php echo $total_applications; ?></div>
                    <div style="color: var(--text-secondary); margin-top: 0.5rem;">एकूण अर्ज / Total Applications</div>
                    <div style="margin-top: 0.5rem; color: #10b981; font-size: 0.875rem;">
                        <i class="fas fa-check-circle"></i> <?php echo $approved_applications; ?> मंजूर / Approved
                    </div>
                </div>
            </div>
            
            <!-- Quick Actions -->
            <h2 style="font-size: 1.75rem; margin-bottom: 1rem; color: var(--text-primary);">
                द्रुत क्रिया / Quick Actions
            </h2>
            
            <div class="quick-actions">
                <a href="complaints.php" class="action-btn fade-in-up">
                    <div class="action-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600;">नवीन तक्रार</div>
                        <div style="font-size: 0.875rem; color: var(--text-secondary);">New Complaint</div>
                    </div>
                </a>
                
                <a href="schemes.php" class="action-btn fade-in-up">
                    <div class="action-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600;">योजना पहा</div>
                        <div style="font-size: 0.875rem; color: var(--text-secondary);">View Schemes</div>
                    </div>
                </a>
                
                <a href="notices.php" class="action-btn fade-in-up">
                    <div class="action-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600;">सूचना</div>
                        <div style="font-size: 0.875rem; color: var(--text-secondary);">Notices</div>
                    </div>
                </a>
                
                <a href="events.php" class="action-btn fade-in-up">
                    <div class="action-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600;">कार्यक्रम</div>
                        <div style="font-size: 0.875rem; color: var(--text-secondary);">Events</div>
                    </div>
                </a>
            </div>
            
            <!-- Recent Complaints -->
            <div class="card" style="margin-bottom: 2rem;">
                <h3 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--text-primary);">
                    <i class="fas fa-history"></i> अलीकडील तक्रारी / Recent Complaints
                </h3>
                
                <?php if ($complaints_result && mysqli_num_rows($complaints_result) > 0): ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: var(--bg-secondary);">
                                <th style="padding: 1rem; text-align: left;">विषय / Subject</th>
                                <th style="padding: 1rem; text-align: left;">प्रकार / Type</th>
                                <th style="padding: 1rem; text-align: left;">स्थिती / Status</th>
                                <th style="padding: 1rem; text-align: left;">तारीख / Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($complaint = mysqli_fetch_assoc($complaints_result)): ?>
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 1rem;"><?php echo $complaint['subject']; ?></td>
                                <td style="padding: 1rem;"><?php echo ucfirst($complaint['complaint_type']); ?></td>
                                <td style="padding: 1rem;">
                                    <span class="status-badge status-<?php echo $complaint['status']; ?>">
                                        <?php echo ucfirst(str_replace('_', ' ', $complaint['status'])); ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem;"><?php echo date('d M Y', strtotime($complaint['submitted_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <div style="margin-top: 1.5rem; text-align: center;">
                    <a href="complaints.php" class="btn btn-outline">सर्व तक्रारी पहा / View All Complaints</a>
                </div>
                <?php else: ?>
                <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                    अद्याप कोणतीही तक्रार नाही / No complaints yet
                </p>
                <?php endif; ?>
            </div>
            
            <!-- Recent Applications -->
            <div class="card">
                <h3 style="font-size: 1.5rem; margin-bottom: 1.5rem; color: var(--text-primary);">
                    <i class="fas fa-file-alt"></i> अलीकडील अर्ज / Recent Applications
                </h3>
                
                <?php if ($applications_result && mysqli_num_rows($applications_result) > 0): ?>
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background: var(--bg-secondary);">
                                <th style="padding: 1rem; text-align: left;">योजना / Scheme</th>
                                <th style="padding: 1rem; text-align: left;">अर्ज क्रमांक / App No.</th>
                                <th style="padding: 1rem; text-align: left;">स्थिती / Status</th>
                                <th style="padding: 1rem; text-align: left;">तारीख / Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($app = mysqli_fetch_assoc($applications_result)): ?>
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 1rem;"><?php echo $app['scheme_name_mr']; ?></td>
                                <td style="padding: 1rem;"><strong><?php echo $app['application_number']; ?></strong></td>
                                <td style="padding: 1rem;">
                                    <span class="status-badge status-<?php echo $app['status']; ?>">
                                        <?php echo ucfirst($app['status']); ?>
                                    </span>
                                </td>
                                <td style="padding: 1rem;"><?php echo date('d M Y', strtotime($app['applied_at'])); ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <?php else: ?>
                <p style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                    अद्याप कोणताही अर्ज नाही / No applications yet
                </p>
                <?php endif; ?>
            </div>
            
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
    
</body>
</html>
