<?php
require_once '../config/config.php';

// Fetch all active schemes
$query = "SELECT * FROM schemes WHERE status = 'active' ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>सरकारी योजना / Government Schemes - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .page-header {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(124, 58, 237, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1450101499163-c8848c66ca85?w=1920&q=80') center/cover;
            color: white;
            padding: 5rem 0 3rem;
            text-align: center;
        }
        
        .scheme-card {
            background: var(--bg-primary);
            border-radius: var(--radius-lg);
            padding: var(--spacing-lg);
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
            margin-bottom: var(--spacing-lg);
        }
        
        .scheme-card:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow-xl);
        }
        
        .scheme-badge {
            display: inline-block;
            background: var(--gradient-primary);
            color: white;
            padding: 0.375rem 1rem;
            border-radius: var(--radius-full);
            font-size: 0.875rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
            padding: 1rem;
            background: var(--bg-secondary);
            border-radius: var(--radius-md);
        }
        
        .detail-item {
            display: flex;
            align-items: start;
            gap: 0.5rem;
        }
        
        .detail-item i {
            color: var(--primary);
            margin-top: 0.25rem;
        }
    </style>
</head>
<body>
    
    <?php include '../includes/header.php'; ?>
    
    <div class="page-header">
        <div class="container">
            <h1>सरकारी योजना</h1>
            <h2 style="font-size: 2rem; margin-top: 0.5rem;">Government Schemes</h2>
            <p style="font-size: 1.125rem; margin-top: 1rem;">नागरिकांसाठी उपलब्ध सरकारी योजना / Available Government Schemes for Citizens</p>
        </div>
    </div>
    
    <section class="section">
        <div class="container">
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($scheme = mysqli_fetch_assoc($result)): ?>
                <div class="scheme-card fade-in-up">
                    <span class="scheme-badge">सक्रिय योजना / Active Scheme</span>
                    
                    <h2 style="font-size: 1.75rem; margin-bottom: 0.5rem; color: var(--primary);">
                        <?php echo $scheme['scheme_name_mr']; ?>
                    </h2>
                    <h3 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--text-secondary);">
                        <?php echo $scheme['scheme_name_en']; ?>
                    </h3>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <h4 style="font-size: 1.125rem; margin-bottom: 0.5rem;">विवरण / Description:</h4>
                        <p style="color: var(--text-secondary); line-height: 1.8;">
                            <?php echo nl2br($scheme['description_mr']); ?>
                        </p>
                        <p style="color: var(--text-secondary); line-height: 1.8; margin-top: 0.5rem;">
                            <?php echo nl2br($scheme['description_en']); ?>
                        </p>
                    </div>
                    
                    <div class="details-grid">
                        <div class="detail-item">
                            <i class="fas fa-check-circle"></i>
                            <div>
                                <strong>पात्रता / Eligibility:</strong><br>
                                <span style="color: var(--text-secondary);"><?php echo nl2br($scheme['eligibility']); ?></span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-gift"></i>
                            <div>
                                <strong>लाभ / Benefits:</strong><br>
                                <span style="color: var(--text-secondary);"><?php echo nl2br($scheme['benefits']); ?></span>
                            </div>
                        </div>
                        
                        <div class="detail-item">
                            <i class="fas fa-file-alt"></i>
                            <div>
                                <strong>आवश्यक कागदपत्रे / Required Documents:</strong><br>
                                <span style="color: var(--text-secondary);"><?php echo nl2br($scheme['documents_required']); ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 1.5rem;">
                        <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="apply_scheme.php?id=<?php echo $scheme['id']; ?>" class="btn btn-primary">
                            <i class="fas fa-file-upload"></i>
                            अर्ज करा / Apply Now
                        </a>
                        <?php else: ?>
                        <a href="login.php" class="btn btn-outline">
                            <i class="fas fa-sign-in-alt"></i>
                            अर्ज करण्यासाठी लॉगिन करा / Login to Apply
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
            <div class="card text-center" style="padding: 3rem;">
                <i class="fas fa-inbox" style="font-size: 4rem; color: var(--text-light); margin-bottom: 1rem;"></i>
                <h3>सध्या कोणतीही योजना उपलब्ध नाही</h3>
                <p style="color: var(--text-secondary);">No schemes available at the moment</p>
            </div>
            <?php endif; ?>
            
        </div>
    </section>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
    
</body>
</html>
