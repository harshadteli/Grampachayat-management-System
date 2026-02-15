<?php
require_once '../config/config.php';

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = false;

// Handle registration submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize_input($_POST['full_name']);
    $email = sanitize_input($_POST['email']);
    $phone = sanitize_input($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $aadhar = sanitize_input($_POST['aadhar']);
    $address = sanitize_input($_POST['address']);
    $gender = sanitize_input($_POST['gender']);
    $dob = sanitize_input($_POST['dob']);
    $occupation = sanitize_input($_POST['occupation']);
    
    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($password) || empty($aadhar)) {
        $error = 'कृपया सर्व आवश्यक फील्ड भरा / Please fill all required fields';
    } elseif ($password !== $confirm_password) {
        $error = 'पासवर्ड जुळत नाही / Passwords do not match';
    } elseif (strlen($password) < 6) {
        $error = 'पासवर्ड किमान ६ वर्णांचा असावा / Password must be at least 6 characters';
    } elseif (!preg_match('/^[6-9]\d{9}$/', $phone)) {
        $error = 'कृपया वैध मोबाइल नंबर प्रविष्ट करा / Please enter a valid 10-digit mobile number';
    } elseif (strlen($aadhar) !== 12 || !is_numeric($aadhar)) {
        $error = 'कृपया वैध १२ अंकी आधार नंबर प्रविष्ट करा / Please enter a valid 12-digit Aadhar number';
    } else {
        // Check if email already exists
        $check_email = "SELECT id FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $check_email);
        
        if (mysqli_num_rows($result) > 0) {
            $error = 'हा ईमेल आधीपासून नोंदणीकृत आहे / This email is already registered';
        } else {
            // Check if Aadhar already exists
            $check_aadhar = "SELECT id FROM citizens WHERE aadhar_number = '$aadhar'";
            $result_aadhar = mysqli_query($conn, $check_aadhar);
            
            if (mysqli_num_rows($result_aadhar) > 0) {
                $error = 'हा आधार नंबर आधीपासून नोंदणीकृत आहे / This Aadhar number is already registered';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                
                // Insert user
                $insert_user = "INSERT INTO users (full_name, email, phone, password, role, status) 
                               VALUES ('$full_name', '$email', '$phone', '$hashed_password', 'citizen', 'active')";
                
                if (mysqli_query($conn, $insert_user)) {
                    $user_id = mysqli_insert_id($conn);
                    
                    // Insert citizen details
                    $insert_citizen = "INSERT INTO citizens (user_id, aadhar_number, address, gender, date_of_birth, occupation) 
                                      VALUES ($user_id, '$aadhar', '$address', '$gender', '$dob', '$occupation')";
                    
                    if (mysqli_query($conn, $insert_citizen)) {
                        $success = true;
                        header('Location: login.php?registered=1');
                        exit();
                    } else {
                        $error = 'नोंदणी अयशस्वी / Registration failed';
                    }
                } else {
                    $error = 'नोंदणी अयशस्वी / Registration failed';
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>नोंदणी / Registration - ग्रामपंचायत ठिकपुरली</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .register-container {
            min-height: 100vh;
            padding: 4rem 0;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
        }
        
        .register-box {
            background: var(--bg-primary);
            border-radius: 1.5rem;
            padding: 3rem;
            max-width: 800px;
            margin: 0 auto;
            box-shadow: var(--shadow-xl);
        }
        
        .register-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .register-header img {
            width: 80px;
            height: 80px;
            margin: 0 auto 1rem;
            border-radius: 1rem;
        }
        
        .register-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.5rem;
        }
        
        @media (max-width: 767px) {
            .register-box {
                padding: 2rem 1.5rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    
    <div class="register-container">
        <div class="container">
            <div class="register-box">
                <div class="register-header">
                    <img src="https://cdn-icons-png.flaticon.com/512/2991/2991235.png" alt="Logo">
                    <h1>नवीन नोंदणी / New Registration</h1>
                    <p style="color: var(--text-secondary);">ग्रामपंचायत ठिकपुरली / Grampanchayat Thikpurli</p>
                </div>
                
                <?php if ($error): ?>
                <div class="alert alert-danger" style="margin-bottom: 1.5rem; padding: 1rem; background: #fee2e2; color: #991b1b; border-radius: 0.5rem;">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <h3 style="margin-bottom: 1.5rem; font-size: 1.25rem; color: var(--text-primary);">
                        <i class="fas fa-user"></i> वैयक्तिक माहिती / Personal Information
                    </h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">संपूर्ण नाव / Full Name *</label>
                            <input type="text" name="full_name" class="form-control" placeholder="आपले संपूर्ण नाव" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">ईमेल / Email *</label>
                            <input type="email" name="email" class="form-control" placeholder="your@email.com" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">मोबाइल नंबर / Mobile Number *</label>
                            <input type="tel" name="phone" class="form-control" placeholder="10 अंकी मोबाइल नंबर" maxlength="10" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">आधार नंबर / Aadhar Number *</label>
                            <input type="text" name="aadhar" class="form-control" placeholder="12 अंकी आधार नंबर" maxlength="12" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">लिंग / Gender *</label>
                            <select name="gender" class="form-control" required>
                                <option value="">निवडा / Select</option>
                                <option value="male">पुरुष / Male</option>
                                <option value="female">महिला / Female</option>
                                <option value="other">इतर / Other</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">जन्मतारीख / Date of Birth</label>
                            <input type="date" name="dob" class="form-control">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">पत्ता / Address</label>
                        <textarea name="address" class="form-control" rows="3" placeholder="आपला संपूर्ण पत्ता"></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">व्यवसाय / Occupation</label>
                        <input type="text" name="occupation" class="form-control" placeholder="उदा. शेतकरी, व्यापारी, अध्यापक">
                    </div>
                    
                    <hr style="margin: 2rem 0; border: none; border-top: 1px solid #e2e8f0;">
                    
                    <h3 style="margin-bottom: 1.5rem; font-size: 1.25rem; color: var(--text-primary);">
                        <i class="fas fa-lock"></i> पासवर्ड सेट करा / Set Password
                    </h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">पासवर्ड / Password *</label>
                            <input type="password" name="password" class="form-control" placeholder="किमान ६ वर्ण" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">पासवर्ड पुन्हा प्रविष्ट करा / Confirm Password *</label>
                            <input type="password" name="confirm_password" class="form-control" placeholder="पासवर्ड पुन्हा टाका" required>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; margin-top: 1.5rem;">
                        <i class="fas fa-user-plus"></i>
                        नोंदणी करा / Register
                    </button>
                </form>
                
                <div style="text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                    <p style="color: var(--text-secondary);">
                        आधीच खाते आहे? / Already have an account?
                        <a href="login.php" style="color: var(--primary); font-weight: 600;">लॉगिन करा / Login</a>
                    </p>
                    <p style="margin-top: 0.5rem;">
                        <a href="../index.php" style="color: var(--text-secondary);">
                            <i class="fas fa-arrow-left"></i>
                            मुख्यपृष्ठावर परत या / Back to Home
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>
