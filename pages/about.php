<?php
require_once '../config/config.php';

// Fetch village information
$query = "SELECT * FROM village_info";
$result = mysqli_query($conn, $query);
$village_info = [];
while ($row = mysqli_fetch_assoc($result)) {
    $village_info[$row['field_name']] = $row;
}
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>गावाबद्दल / About - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .page-header {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.9) 0%, rgba(124, 58, 237, 0.9) 100%),
                        url('https://images.unsplash.com/photo-1566127992631-137a642a90f4?w=1920&q=80') center/cover;
            color: white;
            padding: 5rem 0 3rem;
            text-align: center;
        }
        
        .info-card {
            display: flex;
            gap: 1rem;
            padding: 1.5rem;
            background: var(--bg-secondary);
            border-radius: var(--radius-md);
            border-left: 4px solid var(--primary);
        }
        
        .info-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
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
                        <li><a href="complaints.php">तक्रार / Complaints</a></li>
                        <li><a href="login.php" class="btn btn-primary btn-sm">लॉगिन / Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <div class="page-header">
        <div class="container">
            <h1>गावाबद्दल माहिती</h1>
            <h2 style="font-size: 2rem; margin-top: 0.5rem;">About Our Village</h2>
            <p style="font-size: 1.125rem; margin-top: 1rem;">ग्रामपंचायत ठिकपुरली, राधानगरी, कोल्हापूर</p>
        </div>
    </div>
    
    <section class="section">
        <div class="container">
            
            <div class="card" style="padding: 3rem; margin-bottom: 3rem;">
                <h2 style="text-align: center; font-size: 2rem; margin-bottom: 2rem;">गावाचा परिचय / Village Introduction</h2>
                
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--text-secondary); margin-bottom: 1.5rem;">
                    ठिकपुरली हे महाराष्ट्रातील कोल्हापूर जिल्ह्यातील राधानगरी तालुक्यातील एक समृद्ध गाव आहे. हे गाव शेतीप्रधान असून येथे सुमारे २५०० नागरिक राहतात. 
                    गावात शिक्षण, आरोग्य आणि इतर मूलभूत सुविधा उपलब्ध आहेत.
                </p>
                
                <p style="font-size: 1.125rem; line-height: 1.8; color: var(--text-secondary);">
                    Thikpurli is a prosperous village in Radhanagri taluka of Kolhapur district in Maharashtra. This agriculture-based village has approximately 2500 citizens. 
                    The village has education, healthcare, and other basic amenities available.
                </p>
            </div>
            
            <h2 style="text-align: center; font-size: 2rem; margin-bottom: 2rem;">गावाची माहिती / Village Information</h2>
            
            <div class="grid grid-2" style="gap: 1.5rem;">
                <div class="info-card fade-in-up">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">गावाचे नाव / Village Name</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['village_name']['field_value_mr'] ?? 'ठिकपुरली'; ?> / 
                            <?php echo $village_info['village_name']['field_value_en'] ?? 'Thikpurli'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="info-card fade-in-up">
                    <div class="info-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">तालुका / Taluka</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['taluka']['field_value_mr'] ?? 'राधानगरी'; ?> / 
                            <?php echo $village_info['taluka']['field_value_en'] ?? 'Radhanagri'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="info-card fade-in-up">
                    <div class="info-icon">
                        <i class="fas fa-city"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">जिल्हा / District</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['district']['field_value_mr'] ?? 'कोल्हापूर'; ?> / 
                            <?php echo $village_info['district']['field_value_en'] ?? 'Kolhapur'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="info-card fade-in-up">
                    <div class="info-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">राज्य / State</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['state']['field_value_mr'] ?? 'महाराष्ट्र'; ?> / 
                            <?php echo $village_info['state']['field_value_en'] ?? 'Maharashtra'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="info-card fade-in-up">
                    <div class="info-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">लोकसंख्या / Population</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['population']['field_value_mr'] ?? '२५००'; ?> / 
                            <?php echo $village_info['population']['field_value_en'] ?? '2500'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="info-card fade-in-up">
                    <div class="info-icon">
                        <i class="fas fa-map"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">क्षेत्रफळ / Area</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['area']['field_value_mr'] ?? '५ चौ. किमी'; ?> / 
                            <?php echo $village_info['area']['field_value_en'] ?? '5 Sq. Km'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="info-card fade-in-up">
                    <div class="info-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">सरपंच / Sarpanch</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['sarpanch_name']['field_value_mr'] ?? 'श्री. संजय पाटील'; ?> / 
                            <?php echo $village_info['sarpanch_name']['field_value_en'] ?? 'Shri. Sanjay Patil'; ?>
                        </p>
                    </div>
                </div>
                
                <div class="info-card fade-in-up">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; margin-bottom: 0.5rem;">पिन कोड / PIN Code</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['pincode']['field_value_en'] ?? '416213'; ?>
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="card" style="padding: 2rem; margin-top: 3rem; background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);">
                <h2 style="text-align: center; font-size: 1.75rem; margin-bottom: 2rem;">
                    <i class="fas fa-phone-alt"></i> संपर्क माहिती / Contact Information
                </h2>
                
                <div class="grid grid-2" style="gap: 2rem;">
                    <div style="text-align: center;">
                        <div style="font-size: 2.5rem; color: var(--primary); margin-bottom: 0.5rem;">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">फोन / Phone</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['contact_phone']['field_value_mr'] ?? '०२३२-२३४५६७८'; ?><br>
                            <?php echo $village_info['contact_phone']['field_value_en'] ?? '0232-2345678'; ?>
                        </p>
                    </div>
                    
                    <div style="text-align: center;">
                        <div style="font-size: 2.5rem; color: var(--primary); margin-bottom: 0.5rem;">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem;">ईमेल / Email</h3>
                        <p style="color: var(--text-secondary);">
                            <?php echo $village_info['contact_email']['field_value_en'] ?? 'sarpanch@thikpurli.gov.in'; ?>
                        </p>
                    </div>
                </div>
            </div>
            
        </div>
    </section>
    
    <script src="../assets/js/main.js"></script>
    
</body>
</html>
