<?php
require_once '../config/config.php';

// Fetch all notices
$query = "SELECT n.*, u.full_name as published_by_name 
          FROM notices n 
          LEFT JOIN users u ON n.published_by = u.id 
          WHERE n.is_active = 1 
          ORDER BY n.published_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>सूचना / Notices - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    
    <!-- Simplified header for this example -->
    <header class="header">
        <div class="topbar">
            <div class="container">
                <div class="topbar-content">
                    <div class="topbar-item">
                        <i class="fas fa-phone"></i>
                        <span>०२३२-२३४५६७८</span>
                    </div>
                </div>
            </div>
        </div>
        <nav class="navbar">
            <div class="container">
                <div class="navbar-content">
                    <div class="logo">
                        <img src="https://cdn-icons-png.flaticon.com/512/2991/2991235.png" alt="Logo">
                        <div>
                            <div style="font-size: 1.5rem; line-height: 1;">ग्रामपंचायत</div>
                            <div style="font-size: 0.875rem; font-weight: 400;">ठिकपुरली, राधानगरी</div>
                        </div>
                    </div>
                    <ul class="nav-menu">
                        <li><a href="../index.php">मुख्यपृष्ठ / Home</a></li>
                        <li><a href="schemes.php">योजना / Schemes</a></li>
                        <li><a href="notices.php">सूचना / Notices</a></li>
                        <li><a href="complaints.php">तक्रार / Complaints</a></li>
                        <li><a href="login.php" class="btn btn-primary btn-sm">लॉगिन / Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <section class="section" style="padding-top: 3rem;">
        <div class="container">
            <div class="section-title">
                <h1>सूचना फलक</h1>
                <h2 style="font-size: 2rem; margin-top: 0.5rem;">Notice Board</h2>
                <p class="section-subtitle">सर्व सूचना आणि जाहिराती / All Notices and Announcements</p>
            </div>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="grid grid-2" style="gap: 1.5rem;">
                    <?php while ($notice = mysqli_fetch_assoc($result)): ?>
                    <div class="card fade-in-up">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <span style="background: <?php 
                                echo $notice['notice_type'] === 'urgent' ? '#ef4444' : 
                                     ($notice['notice_type'] === 'meeting' ? '#3b82f6' : 
                                      ($notice['notice_type'] === 'event' ? '#10b981' : '#6b7280'));
                            ?>; color: white; padding: 0.375rem 0.875rem; border-radius: 999px; font-size: 0.875rem; font-weight: 600;">
                                <?php 
                                $type_labels = [
                                    'urgent' => 'तातडीची / Urgent',
                                    'meeting' => 'बैठक / Meeting',
                                    'event' => 'कार्यक्रम / Event',
                                    'general' => 'सामान्य / General'
                                ];
                                echo $type_labels[$notice['notice_type']];
                                ?>
                            </span>
                            <span style="color: var(--text-secondary); font-size: 0.875rem;">
                                <?php echo time_ago($notice['published_at']); ?>
                            </span>
                        </div>
                        
                        <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem; color: var(--primary);">
                            <?php echo $notice['title_mr']; ?>
                        </h3>
                        <h4 style="font-size: 1.125rem; margin-bottom: 1rem; color: var(--text-secondary);">
                            <?php echo $notice['title_en']; ?>
                        </h4>
                        
                        <p style="color: var(--text-secondary); line-height: 1.8; margin-bottom: 0.75rem;">
                            <?php echo nl2br($notice['content_mr']); ?>
                        </p>
                        <p style="color: var(--text-secondary); line-height: 1.8;">
                            <?php echo nl2br($notice['content_en']); ?>
                        </p>
                        
                        <?php if ($notice['attachment']): ?>
                        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                            <a href="../uploads/notices/<?php echo $notice['attachment']; ?>" 
                               target="_blank" 
                               class="btn btn-outline">
                                <i class="fas fa-download"></i>
                                संलग्नक डाउनलोड करा / Download Attachment
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
            <div class="card text-center" style="padding: 3rem;">
                <i class="fas fa-inbox" style="font-size: 4rem; color: var(--text-light); margin-bottom: 1rem;"></i>
                <h3>सध्या कोणतीही सूचना उपलब्ध नाही</h3>
                <p style="color: var(--text-secondary);">No notices available at the moment</p>
            </div>
            <?php endif; ?>
        </div>
    </section>
    
    <script src="../assets/js/main.js"></script>
    
</body>
</html>
