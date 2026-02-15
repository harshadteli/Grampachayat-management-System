<?php
require_once '../config/config.php';

// Fetch all gallery images
$query = "SELECT * FROM gallery ORDER BY uploaded_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>गॅलरी / Gallery - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .page-header {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.9) 0%, rgba(239, 68, 68, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=1920&q=80') center/cover;
            color: white;
            padding: 5rem 0 3rem;
            text-align: center;
        }
        
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }
        
        .gallery-item {
            position: relative;
            border-radius: var(--radius-lg);
            overflow: hidden;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-xl);
        }
        
        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }
        
        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 1.5rem 1rem 1rem;
           color: white;
            transform: translateY(100%);
            transition: var(--transition);
        }
        
        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
    </style>
</head>
<body>
    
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
                        <li><a href="about.php">माहिती / About</a></li>
                        <li><a href="gallery.php">गॅलरी / Gallery</a></li>
                        <li><a href="login.php" class="btn btn-primary btn-sm">लॉगिन / Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <div class="page-header">
        <div class="container">
            <h1>फोटो गॅलरी</h1>
            <h2 style="font-size: 2rem; margin-top: 0.5rem;">Photo Gallery</h2>
            <p style="font-size: 1.125rem; margin-top: 1rem;">गावातील विविध कार्यक्रम आणि ठिकाणे / Village Events and Places</p>
        </div>
    </div>
    
    <section class="section">
        <div class="container">
            
            <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="gallery-grid">
                <?php while ($image = mysqli_fetch_assoc($result)): ?>
                <div class="gallery-item fade-in-up">
                    <img src="<?php echo $image['image_path']; ?>" 
                         alt="<?php echo $image['title_en']; ?>">
                    <div class="gallery-overlay">
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.25rem;">
                            <?php echo $image['title_mr']; ?>
                        </h3>
                        <p style="font-size: 0.95rem; opacity: 0.9;">
                            <?php echo $image['title_en']; ?>
                        </p>
                        <?php if ($image['category']): ?>
                        <span style="display: inline-block; margin-top: 0.5rem; padding: 0.25rem 0.75rem; background: rgba(255,255,255,0.2); border-radius: 999px; font-size: 0.875rem;">
                            <?php echo $image['category']; ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="card text-center" style="padding: 3rem;">
                <i class="fas fa-image" style="font-size: 4rem; color: var(--text-light); margin-bottom: 1rem;"></i>
                <h3>गॅलरी रिक्त आहे</h3>
                <p style="color: var(--text-secondary);">Gallery is empty</p>
            </div>
            <?php endif; ?>
            
        </div>
    </section>
    
    <script src="../assets/js/main.js"></script>
    
</body>
</html>
