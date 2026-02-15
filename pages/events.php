<?php
require_once '../config/config.php';

// Fetch all active events
$query = "SELECT * FROM events ORDER BY event_date DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>कार्यक्रम / Events - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .page-header {
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.9) 0%, rgba(59, 130, 246, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1920&q=80') center/cover;
            color: white;
            padding: 5rem 0 3rem;
            text-align: center;
        }
        
        .event-card {
            display: flex;
            gap: 1.5rem;
            background: var(--bg-primary);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            margin-bottom: 1.5rem;
        }
        
        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }
        
        .event-image {
            width: 300px;
            flex-shrink: 0;
            object-fit: cover;
        }
        
        .event-content {
            padding: 1.5rem;
            flex: 1;
        }
        
        .event-date-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: var(--gradient-primary);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-full);
            font-weight: 600;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 767px) {
            .event-card {
                flex-direction: column;
            }
            
            .event-image {
                width: 100%;
                height: 200px;
            }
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
                        <li><a href="schemes.php">योजना / Schemes</a></li>
                        <li><a href="events.php">कार्यक्रम / Events</a></li>
                        <li><a href="login.php" class="btn btn-primary btn-sm">लॉगिन / Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <div class="page-header">
        <div class="container">
            <h1>गावातील कार्यक्रम</h1>
            <h2 style="font-size: 2rem; margin-top: 0.5rem;">Village Events</h2>
            <p style="font-size: 1.125rem; margin-top: 1rem;">आगामी आणि मागील कार्यक्रम / Upcoming and Past Events</p>
        </div>
    </div>
    
    <section class="section">
        <div class="container">
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($event = mysqli_fetch_assoc($result)): ?>
                <div class="event-card fade-in-up">
                    <img src="<?php echo $event['image'] ?: 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&q=80'; ?>" 
                         alt="<?php echo $event['event_name_en']; ?>" 
                         class="event-image">
                    
                    <div class="event-content">
                        <div class="event-date-badge">
                            <i class="fas fa-calendar-day"></i>
                            <?php echo date('d F Y', strtotime($event['event_date'])); ?>
                            <?php if ($event['event_time']): ?>
                            | <i class="fas fa-clock"></i>
                            <?php echo date('h:i A', strtotime($event['event_time'])); ?>
                            <?php endif; ?>
                        </div>
                        
                        <h2 style="font-size: 1.75rem; margin-bottom: 0.5rem; color: var(--primary);">
                            <?php echo $event['event_name_mr']; ?>
                        </h2>
                        <h3 style="font-size: 1.25rem; margin-bottom: 1rem; color: var(--text-secondary);">
                            <?php echo $event['event_name_en']; ?>
                        </h3>
                        
                        <p style="color: var(--text-secondary); line-height: 1.8; margin-bottom: 0.75rem;">
                            <?php echo nl2br($event['description_mr']); ?>
                        </p>
                        <p style="color: var(--text-secondary); line-height: 1.8; margin-bottom: 1rem;">
                            <?php echo nl2br($event['description_en']); ?>
                        </p>
                        
                        <?php if ($event['location']): ?>
                        <div style="display: flex; align-items: center; gap: 0.5rem; color: var(--text-secondary);">
                            <i class="fas fa-map-marker-alt" style="color: var(--primary);"></i>
                            <strong>स्थळ / Location:</strong>
                            <?php echo $event['location']; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
            <div class="card text-center" style="padding: 3rem;">
                <i class="fas fa-calendar-times" style="font-size: 4rem; color: var(--text-light); margin-bottom: 1rem;"></i>
                <h3>सध्या कोणतेही कार्यक्रम नाहीत</h3>
                <p style="color: var(--text-secondary);">No events scheduled at the moment</p>
            </div>
            <?php endif; ?>
            
        </div>
    </section>
    
    <script src="../assets/js/main.js"></script>
    
</body>
</html>
