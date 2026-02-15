<?php
require_once '../config/config.php';

$success = false;
$error = '';

// Handle complaint submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $citizen = get_citizen_by_user_id($_SESSION['user_id']);
    
    if ($citizen) {
        $citizen_id = $citizen['id'];
        $complaint_type = sanitize_input($_POST['complaint_type']);
        $subject = sanitize_input($_POST['subject']);
        $description = sanitize_input($_POST['description']);
        $location = sanitize_input($_POST['location']);
        $priority = sanitize_input($_POST['priority']);
        
        $attachment = null;
        if (isset($_FILES['attachment']) && $_FILES['attachment']['size'] > 0) {
            $upload_result = upload_file($_FILES['attachment'], 'attachments');
            if ($upload_result['success']) {
                $attachment = $upload_result['filename'];
            }
        }
        
        $attach_value = $attachment ? "'$attachment'" : "NULL";
        
        $insert_query = "INSERT INTO complaints (citizen_id, complaint_type, subject, description, location, priority, attachment) 
                        VALUES ($citizen_id, '$complaint_type', '$subject', '$description', '$location', '$priority', $attach_value)";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = true;
        } else {
            $error = 'तक्रार नोंदणी अयशस्वी / Failed to register complaint';
        }
    }
}

// Fetch user's complaints if logged in
$my_complaints = [];
if (isset($_SESSION['user_id'])) {
    $citizen = get_citizen_by_user_id($_SESSION['user_id']);
    if ($citizen) {
        $citizen_id = $citizen['id'];
        $complaints_query = "SELECT * FROM complaints WHERE citizen_id = $citizen_id ORDER BY submitted_at DESC";
        $complaints_result = mysqli_query($conn, $complaints_query);
        while ($row = mysqli_fetch_assoc($complaints_result)) {
            $my_complaints[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>तक्रार नोंदणी / Register Complaint - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .page-header {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.9) 0%, rgba(245, 158, 11, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1920&q=80') center/cover;
            color: white;
            padding: 5rem 0 3rem;
            text-align: center;
        }
        
        .status-badge {
            padding: 0.375rem 0.875rem;
            border-radius: var(--radius-full);
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-block;
        }
        
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-in_progress { background: #dbeafe; color: #1e40af; }
        .status-resolved { background: #d1fae5; color: #065f46; }
        .status-rejected { background: #fee2e2; color: #991b1b; }
        
        .tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .tab {
            padding: 1rem 1.5rem;
            cursor: pointer;
            border: none;
            background: none;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-secondary);
            border-bottom: 3px solid transparent;
            transition: var(--transition);
        }
        
        .tab.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
    </style>
</head>
<body>
    
    <?php include '../includes/header.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <h1>तक्रार नोंदणी</h1>
            <h2 style="font-size: 2rem; margin-top: 0.5rem;">Register Complaint</h2>
            <p style="font-size: 1.125rem; margin-top: 1rem;">आपली समस्या नोंदवा आणि ट्रॅक करा / Report your issues and track them</p>
        </div>
    </div>
    
    <section class="section">
        <div class="container">
            
            <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="card text-center" style="padding: 3rem;">
                <i class="fas fa-lock" style="font-size: 4rem; color: var(--primary); margin-bottom: 1rem;"></i>
                <h2>तक्रार नोंदवण्यासाठी लॉगिन करा</h2>
                <p style="color: var(--text-secondary); font-size: 1.125rem; margin: 1rem 0 2rem;">Login Required to Register Complaint</p>
                <a href="login.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-sign-in-alt"></i>
                    लॉगिन करा / Login
                </a>
            </div>
            <?php else: ?>
            
            <div class="tabs">
                <button class="tab active" onclick="switchTab(0)">नवीन तक्रार / New Complaint</button>
                <button class="tab" onclick="switchTab(1)">माझ्या तक्रारी / My Complaints</button>
            </div>
            
            <!-- New Complaint Tab -->
            <div class="tab-content active" id="tab-0">
                <div class="card">
                    
                    <?php if ($success): ?>
                    <div class="alert alert-success" style="margin-bottom: 1.5rem; padding: 1rem; background: #d1fae5; color: #065f46; border-radius: 0.5rem;">
                        <i class="fas fa-check-circle"></i> तक्रार यशस्वीरित्या नोंदविली! / Complaint successfully registered!
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($error): ?>
                    <div class="alert alert-danger" style="margin-bottom: 1.5rem; padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: 0.5rem;">
                        <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                    </div>
                    <?php endif; ?>
                    
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-row" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem;">
                            <div class="form-group">
                                <label class="form-label">तक्रारीचा प्रकार / Complaint Type *</label>
                                <select name="complaint_type" class="form-control" required>
                                    <option value="">निवडा / Select</option>
                                    <option value="पाणी पुरवठा / Water Supply">पाणी पुरवठा / Water Supply</option>
                                    <option value="रस्ता दुरुस्ती / Road Repair">रस्ता दुरुस्ती / Road Repair</option>
                                    <option value="विजेपुरवठा / Electricity">विजेपुरवठा / Electricity</option>
                                    <option value="स्वच्छता / Sanitation">स्वच्छता / Sanitation</option>
                                    <option value="इतर / Other">इतर / Other</option>
                                </select>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">प्राधान्यता / Priority *</label>
                                <select name="priority" class="form-control" required>
                                    <option value="medium">मध्यम / Medium</option>
                                    <option value="high">उच्च / High</option>
                                    <option value="low">कमी / Low</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">विषय / Subject *</label>
                            <input type="text" name="subject" class="form-control" placeholder="तक्रारीचा विषय" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">संपूर्ण तपशील / Description *</label>
                            <textarea name="description" class="form-control" rows="5" placeholder="तक्रारीचा संपूर्ण तपशील द्या" required></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">स्थान / Location</label>
                            <input type="text" name="location" class="form-control" placeholder="तक्रारीचे ठिकाण">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">संलग्नक / Attachment (Optional)</label>
                            <input type="file" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                            <small style="color: var(--text-secondary); font-size: 0.875rem;">Max 5MB - JPG, PNG, PDF</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 1rem;">
                            <i class="fas fa-paper-plane"></i>
                            तक्रार नोंदवा / Submit Complaint
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- My Complaints Tab -->
            <div class="tab-content" id="tab-1">
                <?php if (count($my_complaints) > 0): ?>
                    <?php foreach ($my_complaints as $complaint): ?>
                    <div class="card" style="margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
                            <div>
                                <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;"><?php echo $complaint['subject']; ?></h3>
                                <p style="color: var(--text-secondary); font-size: 0.875rem;">
                                    <i class="fas fa-calendar"></i> <?php echo date('d M Y, h:i A', strtotime($complaint['submitted_at'])); ?>
                                </p>
                            </div>
                            <span class="status-badge status-<?php echo $complaint['status']; ?>">
                                <?php 
                                $status_labels = [
                                    'pending' => 'प्रलंबित / Pending',
                                    'in_progress' => 'प्रगतीपथावर / In Progress',
                                    'resolved' => 'सोडवले / Resolved',
                                    'rejected' => 'नाकारले / Rejected'
                                ];
                                echo $status_labels[$complaint['status']];
                                ?>
                            </span>
                        </div>
                        
                        <p style="color: var(--text-secondary); margin-bottom: 1rem;"><?php echo nl2br($complaint['description']); ?></p>
                        
                        <div style="display: flex; gap: 2rem; flex-wrap: wrap; padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md);">
                            <div><strong>प्रकार / Type:</strong> <?php echo $complaint['complaint_type']; ?></div>
                            <div><strong>प्राधान्यता / Priority:</strong> <?php echo ucfirst($complaint['priority']); ?></div>
                            <?php if ($complaint['location']): ?>
                            <div><strong>स्थान / Location:</strong> <?php echo $complaint['location']; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($complaint['admin_remarks']): ?>
                        <div style="margin-top: 1rem; padding: 1rem; background: #dbeafe; border-left: 4px solid #3b82f6; border-radius: var(--radius-md);">
                            <strong><i class="fas fa-comment-alt"></i> प्रशासकाची टिप्पणी / Admin Remarks:</strong><br>
                            <p style="margin-top: 0.5rem;"><?php echo nl2br($complaint['admin_remarks']); ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                <div class="card text-center" style="padding: 3rem;">
                    <i class="fas fa-inbox" style="font-size: 4rem; color: var(--text-light); margin-bottom: 1rem;"></i>
                    <h3>अद्याप कोणतीही तक्रार नाही</h3>
                    <p style="color: var(--text-secondary);">You haven't registered any complaints yet</p>
                </div>
                <?php endif; ?>
            </div>
            
            <?php endif; ?>
        </div>
    </section>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
    <script>
        function switchTab(index) {
            document.querySelectorAll('.tab').forEach((tab, i) => {
                tab.classList.toggle('active', i === index);
            });
            document.querySelectorAll('.tab-content').forEach((content, i) => {
                content.classList.toggle('active', i === index);
            });
        }
    </script>
    
</body>
</html>
