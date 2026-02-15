<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ग्रामपंचायत ठिकपुरली, राधानगरी - आधुनिक ग्राम व्यवस्थापन प्रणाली">
    <meta name="keywords" content="ग्रामपंचायत, ठिकपुरली, राधानगरी, कोल्हापूर, Grampanchayat">
    <title>ग्रामपंचायत ठिकपुरली | Grampanchayat Thikpurli, Radhanagri</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    
    <!-- Header -->
    <header class="header">
        <!-- Top Bar -->
        <div class="topbar">
            <div class="container">
                <div class="topbar-content">
                    <div class="topbar-item">
                        <i class="fas fa-phone"></i>
                        <span>०२३२-२३४५६७८ / 0232-2345678</span>
                    </div>
                    <div class="topbar-item">
                        <i class="fas fa-envelope"></i>
                        <span>sarpanch@thikpurli.gov.in</span>
                    </div>
                    <div class="topbar-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>ठिकपुरली, राधानगरी, कोल्हापूर</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Navigation -->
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
                    
                    <button class="mobile-menu-toggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <ul class="nav-menu">
                        <li><a href="index.php">मुख्यपृष्ठ / Home</a></li>
                        <li><a href="pages/about.php">माहिती / About</a></li>
                        <li><a href="pages/schemes.php">योजना / Schemes</a></li>
                        <li><a href="pages/notices.php">सूचना / Notices</a></li>
                        <li><a href="pages/events.php">कार्यक्रम / Events</a></li>
                        <li><a href="pages/complaints.php">तक्रार / Complaints</a></li>
                        <li><a href="pages/gallery.php">गॅलरी / Gallery</a></li>
                        <li><a href="pages/contact.php">संपर्क / Contact</a></li>
                        <li><a href="pages/login.php" class="btn btn-primary btn-sm">लॉगिन / Login</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>ग्रामपंचायत ठिकपुरली</h1>
            <h2 style="font-size: 1.5rem; margin-top: 0.5rem;">Grampanchayat Thikpurli</h2>
            <p>राधानगरी तालुका, कोल्हापूर जिल्हा, महाराष्ट्र</p>
            <p>Radhanagri Taluka, Kolhapur District, Maharashtra</p>
            <div class="flex justify-center gap-3 mt-4" style="margin-top: 2rem; flex-wrap: wrap;">
                <a href="pages/schemes.php" class="btn btn-white btn-lg">
                    <i class="fas fa-clipboard-list"></i>
                    योजना पहा / View Schemes
                </a>
                <a href="pages/complaints.php" class="btn btn-outline btn-lg" style="color: white; border-color: white;">
                    <i class="fas fa-comment-alt"></i>
                    तक्रार नोंदवा / Register Complaint
                </a>
            </div>
        </div>
    </section>
    
    <!-- Quick Services -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>सेवा केंद्र / Service Center</h2>
                <p class="section-subtitle">नागरिकांसाठी त्वरित सेवा / Quick Services for Citizens</p>
            </div>
            
            <div class="grid grid-4">
                <div class="card fade-in-up">
                    <div class="card-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3 class="card-title">सरकारी योजना</h3>
                    <h4 class="card-title" style="font-size: 1rem;">Government Schemes</h4>
                    <p class="card-text">सर्व सरकारी योजनांची माहिती आणि अर्ज करा</p>
                    <a href="pages/schemes.php" class="btn btn-primary mt-3" style="margin-top: 1rem;">
                        अधिक माहिती / More Info
                    </a>
                </div>
                
                <div class="card fade-in-up">
                    <div class="card-icon" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <i class="fas fa-exclamation-circle"></i>
                    </div>
                    <h3 class="card-title">तक्रार नोंदणी</h3>
                    <h4 class="card-title" style="font-size: 1rem;">Register Complaint</h4>
                    <p class="card-text">आपली तक्रार नोंदवा आणि ट्रॅक करा</p>
                    <a href="pages/complaints.php" class="btn btn-primary mt-3" style="margin-top: 1rem;">
                        तक्रार करा / Complain
                    </a>
                </div>
                
                <div class="card fade-in-up">
                    <div class="card-icon" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                        <i class="fas fa-bullhorn"></i>
                    </div>
                    <h3 class="card-title">सूचना फलक</h3>
                    <h4 class="card-title" style="font-size: 1rem;">Notice Board</h4>
                    <p class="card-text">ताज्या सूचना आणि जाहिराती पहा</p>
                    <a href="pages/notices.php" class="btn btn-primary mt-3" style="margin-top: 1rem;">
                        सूचना पहा / View Notices
                    </a>
                </div>
                
                <div class="card fade-in-up">
                    <div class="card-icon" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3 class="card-title">कार्यक्रम</h3>
                    <h4 class="card-title" style="font-size: 1rem;">Events</h4>
                    <p class="card-text">आगामी आणि मागील कार्यक्रम</p>
                    <a href="pages/events.php" class="btn btn-primary mt-3" style="margin-top: 1rem;">
                        कार्यक्रम पहा / View Events
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="grid grid-4">
                <div class="stat-item fade-in-up">
                    <span class="stat-number" data-target="2500">0</span>
                    <div class="stat-label">नागरिक / Citizens</div>
                </div>
                <div class="stat-item fade-in-up">
                    <span class="stat-number" data-target="500">0</span>
                    <div class="stat-label">कुटुंबे / Families</div>
                </div>
                <div class="stat-item fade-in-up">
                    <span class="stat-number" data-target="15">0</span>
                    <div class="stat-label">सक्रिय योजना / Active Schemes</div>
                </div>
                <div class="stat-item fade-in-up">
                    <span class="stat-number" data-target="250">0</span>
                    <div class="stat-label">सोडवलेल्या तक्रारी / Resolved Complaints</div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Latest Notices -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>ताज्या सूचना / Latest Notices</h2>
            </div>
            
            <div class="grid grid-3">
                <div class="card fade-in-up">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <span style="background: #ef4444; color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.875rem; font-weight: 600;">तातडीची / Urgent</span>
                        <span style="color: #64748b; font-size: 0.875rem;">१ दिवस पूर्वी</span>
                    </div>
                    <h3 class="card-title">ग्रामसभा बैठक</h3>
                    <h4 style="font-size: 1rem; margin-bottom: 0.5rem;">Gram Sabha Meeting</h4>
                    <p class="card-text">दिनांक १५ फेब्रुवारी २०२६ रोजी सकाळी ११ वाजता ग्रामपंचायत कार्यालयात ग्रामसभेची बैठक आयोजित करण्यात आली आहे.</p>
                    <a href="pages/notices.php" class="btn btn-outline mt-3" style="margin-top: 1rem;">संपूर्ण वाचा</a>
                </div>
                
                <div class="card fade-in-up">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <span style="background: #f59e0b; color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.875rem; font-weight: 600;">सामान्य / General</span>
                        <span style="color: #64748b; font-size: 0.875rem;">२ दिवस पूर्वी</span>
                    </div>
                    <h3 class="card-title">पाणी पुरवठा बंद</h3>
                    <h4 style="font-size: 1rem; margin-bottom: 0.5rem;">Water Supply Disruption</h4>
                    <p class="card-text">दिनांक १७ फेब्रुवारी २०२६ रोजी पाणी टाकीच्या दुरुस्तीसाठी सकाळी ८ ते दुपारी २ वाजता पाणी पुरवठा बंद राहील.</p>
                    <a href="pages/notices.php" class="btn btn-outline mt-3" style="margin-top: 1rem;">संपूर्ण वाचा</a>
                </div>
                
                <div class="card fade-in-up">
                    <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                        <span style="background: #10b981; color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.875rem; font-weight: 600;">कार्यक्रम / Event</span>
                        <span style="color: #64748b; font-size: 0.875rem;">५ दिवस पूर्वी</span>
                    </div>
                    <h3 class="card-title">स्वच्छता अभियान</h3>
                    <h4 style="font-size: 1rem; margin-bottom: 0.5rem;">Cleanliness Drive</h4>
                    <p class="card-text">रविवार दिनांक २० फेब्रुवारी रोजी गावात स्वच्छता अभियान राबविण्यात येणार आहे. सर्व नागरिकांनी सहभागी व्हावे.</p>
                    <a href="pages/notices.php" class="btn btn-outline mt-3" style="margin-top: 1rem;">संपूर्ण वाचा</a>
                </div>
            </div>
            
            <div class="text-center mt-4" style="margin-top: 2rem;">
                <a href="pages/notices.php" class="btn btn-primary btn-lg">सर्व सूचना पहा / View All Notices</a>
            </div>
        </div>
    </section>
    
    <!-- About Village -->
    <section class="section" style="background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);">
        <div class="container">
            <div class="grid grid-2" style="align-items: center; gap: 3rem;">
                <div class="fade-in-up">
                    <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">गावाबद्दल</h2>
                    <h3 style="font-size: 2rem; margin-bottom: 1.5rem;">About Our Village</h3>
                    <p style="font-size: 1.125rem; line-height: 1.8; color: var(--text-secondary); margin-bottom: 1rem;">
                        ठिकपुरली हे राधानगरी तालुक्यातील एक समृद्ध गाव आहे. गावात सुमारे २५०० नागरिक राहतात. 
                        आमचे गाव शेतीप्रधान असून येथील नागरिक प्रामुख्याने शेतीवर अवलंबून आहेत.
                    </p>
                    <p style="font-size: 1.125rem; line-height: 1.8; color: var(--text-secondary);">
                        Thikpurli is a prosperous village in Radhanagri taluka with approximately 2500 citizens. 
                        Our village is agriculture-based and the citizens primarily depend on farming.
                    </p>
                    <a href="pages/about.php" class="btn btn-primary btn-lg mt-4" style="margin-top: 2rem;">
                        अधिक वाचा / Read More
                    </a>
                </div>
                <div class="fade-in-up">
                    <img src="https://images.unsplash.com/photo-1566127992631-137a642a90f4?w=800&q=80" 
                         alt="Village" 
                         style="border-radius: 1rem; box-shadow: var(--shadow-xl); width: 100%;">
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>ग्रामपंचायत ठिकपुरली</h4>
                    <p>राधानगरी तालुका<br>कोल्हापूर जिल्हा<br>महाराष्ट्र - ४१६२१३</p>
                    <p style="margin-top: 1rem;">
                        <strong>Grampanchayat Thikpurli</strong><br>
                        Radhanagri Taluka<br>
                        Kolhapur District<br>
                        Maharashtra - 416213
                    </p>
                </div>
                
                <div class="footer-section">
                    <h4>द्रुत दुवे / Quick Links</h4>
                    <ul>
                        <li><a href="pages/schemes.php">योजना / Schemes</a></li>
                        <li><a href="pages/complaints.php">तक्रार / Complaints</a></li>
                        <li><a href="pages/notices.php">सूचना / Notices</a></li>
                        <li><a href="pages/events.php">कार्यक्रम / Events</a></li>
                        <li><a href="pages/gallery.php">गॅलरी / Gallery</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>संपर्क / Contact</h4>
                    <ul>
                        <li><i class="fas fa-phone"></i> ०२३२-२३४५६७८</li>
                        <li><i class="fas fa-envelope"></i> sarpanch@thikpurli.gov.in</li>
                        <li><i class="fas fa-clock"></i> सोम - शुक्र: 10:00 - 17:00</li>
                        <li style="margin-top: 0.5rem;">Mon - Fri: 10:00 AM - 5:00 PM</li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>सोशल मीडिया / Social Media</h4>
                    <div style="display: flex; gap: 1rem; margin-top: 1rem; font-size: 1.5rem;">
                        <a href="#" style="color: rgba(255, 255, 255, 0.7);"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="color: rgba(255, 255, 255, 0.7);"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="color: rgba(255, 255, 255, 0.7);"><i class="fab fa-instagram"></i></a>
                        <a href="#" style="color: rgba(255, 255, 255, 0.7);"><i class="fab fa-youtube"></i></a>
                    </div>
                    <div style="margin-top: 1.5rem;">
                        <a href="admin/index.php" class="btn btn-white">
                            <i class="fas fa-lock"></i>
                            Admin Login
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2026 ग्रामपंचायत ठिकपुरली | Grampanchayat Thikpurli. All Rights Reserved.</p>
                <p style="margin-top: 0.5rem; font-size: 0.875rem;">Designed & Developed with ❤️ for Digital India</p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
    
</body>
</html>
