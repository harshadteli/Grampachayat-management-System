<?php
require_once '../config/config.php';

$success = '';
$error = '';

// Handle contact form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize_input($_POST['name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $subject = sanitize_input($_POST['subject']);
    $message = sanitize_input($_POST['message']);
    
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error = 'कृपया सर्व आवश्यक फील्ड भरा / Please fill all required fields';
    } else {
        // Here you could add email sending or database storage
        // For now, just show success message
        $success = 'तुमचा संदेश यशस्वीरित्या पाठवला! आम्ही लवकरच संपर्क करू / Your message has been sent successfully! We will contact you soon.';
    }
}
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>संपर्क / Contact - ग्रामपंचायत ठिकपुरली</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .contact-container {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
            padding: 2rem 0;
        }
        
        .page-header {
            background: var(--gradient-primary);
            color: white;
            border-radius: 1.5rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-xl);
            text-align: center;
        }
        
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }
        
        .contact-info-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            text-align: center;
            transition: var(--transition);
        }
        
        .contact-info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }
        
        .contact-icon {
            width: 70px;
            height: 70px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: white;
        }
        
        .contact-form-section {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: var(--shadow-md);
        }
        
        .map-section {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            margin-top: 2rem;
        }
        
        .map-container {
            width: 100%;
            height: 400px;
            border-radius: 0.5rem;
            overflow: hidden;
            margin-top: 1rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
        }
        
        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }
        
        .alert-danger {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
    
    <?php include '../includes/header.php'; ?>
    
    <div class="contact-container">
        <div class="container">
            
            <div class="page-header fade-in-up">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">आमच्याशी संपर्क साधा</h1>
                <h2 style="font-size: 1.75rem; opacity: 0.9;">Contact Us</h2>
                <p style="margin-top: 1rem; opacity: 0.9;">आम्ही तुम्हाला मदत करण्यासाठी येथे आहोत / We are here to help you</p>
            </div>
            
            <!-- Contact Info Cards -->
            <div class="contact-grid">
                <div class="contact-info-card fade-in-up">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--primary);">पत्ता / Address</h3>
                    <p style="color: var(--text-secondary);">
                        ग्रामपंचायत कार्यालय<br>
                        ठिकपुरली, राधानगरी<br>
                        जिल्हा कोल्हापूर - ४१६२०७<br>
                        महाराष्ट्र, भारत
                    </p>
                </div>
                
                <div class="contact-info-card fade-in-up">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--primary);">फोन / Phone</h3>
                    <p style="color: var(--text-secondary);">
                        कार्यालय: ०२३२-२३४५६७८<br>
                        Office: 0232-2345678<br>
                        मोबाईल: +९१ ९८५०१२३४५६<br>
                        Mobile: +91 9850123456
                    </p>
                </div>
                
                <div class="contact-info-card fade-in-up">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3 style="font-size: 1.25rem; margin-bottom: 0.5rem; color: var(--primary);">ईमेल / Email</h3>
                    <p style="color: var(--text-secondary);">
                        सरपंच: sarpanch@thikpurli.gov.in<br>
                        Sarpanch: sarpanch@thikpurli.gov.in<br>
                        कार्यालय: office@thikpurli.gov.in<br>
                        Office: office@thikpurli.gov.in
                    </p>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div class="contact-form-section fade-in-up">
                <h3 style="font-size: 1.75rem; margin-bottom: 1.5rem; color: var(--primary); text-align: center;">
                    <i class="fas fa-paper-plane"></i> संदेश पाठवा / Send Message
                </h3>
                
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
                
                <form method="POST" action="">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-user"></i> नाव / Name <span style="color: red;">*</span>
                            </label>
                            <input type="text" name="name" class="form-control" 
                                   placeholder="तुमचे पूर्ण नाव / Your full name" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-envelope"></i> ईमेल / Email <span style="color: red;">*</span>
                            </label>
                            <input type="email" name="email" class="form-control" 
                                   placeholder="your@email.com" 
                                   required>
                        </div>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 1.5rem;">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-phone"></i> फोन नंबर / Phone Number
                            </label>
                            <input type="tel" name="phone" class="form-control" 
                                   placeholder="10-digit number" 
                                   pattern="[0-9]{10}">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-tag"></i> विषय / Subject <span style="color: red;">*</span>
                            </label>
                            <input type="text" name="subject" class="form-control" 
                                   placeholder="संदेशाचा विषय / Message subject" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment"></i> संदेश / Message <span style="color: red;">*</span>
                        </label>
                        <textarea name="message" class="form-control" rows="6" 
                                  placeholder="तुमचा संदेश येथे लिहा / Write your message here" 
                                  required></textarea>
                    </div>
                    
                    <div style="text-align: center; margin-top: 2rem;">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i>
                            संदेश पाठवा / Send Message
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Map Section -->
            <div class="map-section fade-in-up">
                <h3 style="font-size: 1.5rem; margin-bottom: 1rem; color: var(--primary); text-align: center;">
                    <i class="fas fa-map"></i> आमचे स्थान / Our Location
                </h3>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3825.4378260462!2d74.11508911395184!3d16.503979706554166!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc050b42a70b2fd%3A0x4c3e7ecae453436f!2sThikpurli%2C%20Maharashtra%20416208!5e0!3m2!1sen!2sin!4v1771134471220!5m2!1sen!2sin" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                <p style="text-align: center; margin-top: 1rem; color: var(--text-secondary);">
                    <i class="fas fa-info-circle"></i> कार्यालय वेळ: सोमवार ते शनिवार, सकाळी १० ते संध्याकाळी ५<br>
                    Office Hours: Monday to Saturday, 10 AM to 5 PM
                </p>
            </div>
            
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
    
</body>
</html>
