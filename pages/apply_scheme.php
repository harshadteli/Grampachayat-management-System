<?php
require_once '../config/config.php';
check_login();

// Get scheme ID
if (!isset($_GET['id'])) {
    header('Location: schemes.php');
    exit();
}

$scheme_id = (int)$_GET['id'];

// Get scheme details
$query = "SELECT * FROM schemes WHERE id = $scheme_id AND status = 'active'";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: schemes.php');
    exit();
}

$scheme = mysqli_fetch_assoc($result);

// Get citizen info
$user_id = $_SESSION['user_id'];
$citizen = get_citizen_by_user_id($user_id);

if (!$citizen) {
    echo '<div style="padding: 2rem; text-align: center;">';
    echo '<h2>Profile Incomplete</h2>';
    echo '<p>Please contact administrator to complete your citizen registration.</p>';
    echo '<a href="../index.php" class="btn btn-primary">Go to Home</a>';
    echo '</div>';
    exit();
}

$success = '';
$error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $annual_income = sanitize_input($_POST['annual_income']);
    $family_members = sanitize_input($_POST['family_members']);
    $bank_account = sanitize_input($_POST['bank_account']);
    $ifsc_code = sanitize_input($_POST['ifsc_code']);
    $remarks = sanitize_input($_POST['remarks']);
    
    // Handle document upload
    $document_path = '';
    if (isset($_FILES['documents']) && $_FILES['documents']['error'] === UPLOAD_ERR_OK) {
        $upload_result = upload_file($_FILES['documents'], 'scheme_applications');
        if ($upload_result['success']) {
            $document_path = $upload_result['filename'];
        } else {
            $error = isset($upload_result['message']) ? $upload_result['message'] : 'File upload failed';
        }
    }
    
    if (empty($error)) {
        // Generate application number
        $application_number = generate_application_number();
        
        // Insert application
        $insert_query = "INSERT INTO scheme_applications 
                        (application_number, scheme_id, citizen_id, annual_income, family_members, 
                         bank_account, ifsc_code, documents, remarks, status) 
                        VALUES 
                        ('$application_number', $scheme_id, {$citizen['id']}, '$annual_income', 
                         '$family_members', '$bank_account', '$ifsc_code', '$document_path', 
                         '$remarks', 'pending')";
        
        if (mysqli_query($conn, $insert_query)) {
            $success = 'अर्ज यशस्वीरित्या सबमिट केला! / Application submitted successfully! Application Number: ' . $application_number;
        } else {
            $error = 'अर्ज सबमिट करताना त्रुटी / Error submitting application';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="mr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>योजनेसाठी अर्ज करा / Apply for Scheme - <?php echo $scheme['scheme_name_mr']; ?></title>
    
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    
    <style>
        .application-container {
            min-height: 100vh;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05) 0%, rgba(124, 58, 237, 0.05) 100%);
            padding: 2rem 0;
        }
        
        .scheme-info-card {
            background: var(--gradient-primary);
            color: white;
            border-radius: 1.5rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow-xl);
        }
        
        .form-section {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-md);
        }
        
        .form-section h3 {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
            color: var(--primary);
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.5rem;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .alert {
            padding: 1rem;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            font-size: 1rem;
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
        
        .form-actions {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            flex-wrap: wrap;
        }
        
        .form-actions .btn {
            min-width: 200px;
        }
        
        @media (max-width: 640px) {
            .form-actions {
                flex-direction: column;
                gap: 0.75rem;
            }
            
            .form-actions .btn {
                width: 100%;
                min-width: auto;
            }
            
            .form-actions .btn span {
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    
    <?php include '../includes/header.php'; ?>
    
    <div class="application-container">
        <div class="container">
            
            <div class="scheme-info-card fade-in-up">
                <h1 style="font-size: 2rem; margin-bottom: 0.5rem;"><?php echo $scheme['scheme_name_mr']; ?></h1>
                <h2 style="font-size: 1.5rem; opacity: 0.9; margin-bottom: 1rem;"><?php echo $scheme['scheme_name_en']; ?></h2>
                <p style="opacity: 0.9;">योजनेसाठी अर्ज करा / Apply for Scheme</p>
            </div>
            
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <div style="margin-top: 1rem;">
                    <a href="dashboard.php" class="btn btn-primary">डॅशबोर्डवर जा / Go to Dashboard</a>
                </div>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <?php if (!$success): ?>
            <form method="POST" enctype="multipart/form-data">
                
                <!-- Personal Information -->
                <div class="form-section fade-in-up">
                    <h3><i class="fas fa-user"></i> वैयक्तिक माहिती / Personal Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">पूर्ण नाव / Full Name <span style="color: red;">*</span></label>
                            <input type="text" name="full_name" class="form-control" 
                                   value="<?php echo isset($citizen['full_name']) ? $citizen['full_name'] : ''; ?>" 
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">आधार क्रमांक / Aadhar Number</label>
                            <input type="text" class="form-control" value="<?php echo isset($citizen['aadhar_number']) ? $citizen['aadhar_number'] : ''; ?>" readonly>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">मोबाईल नंबर / Mobile Number <span style="color: red;">*</span></label>
                            <input type="tel" name="mobile_number" class="form-control" 
                                   value="<?php echo isset($citizen['mobile_number']) ? $citizen['mobile_number'] : ''; ?>" 
                                   pattern="[0-9]{10}" 
                                   placeholder="10-digit mobile number"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">पत्ता / Address</label>
                            <textarea class="form-control" rows="3" readonly><?php echo isset($citizen['address']) ? $citizen['address'] : ''; ?></textarea>
                        </div>
                    </div>
                </div>
                
                <!-- Application Details -->
                <div class="form-section fade-in-up">
                    <h3><i class="fas fa-file-alt"></i> अर्ज तपशील / Application Details</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-rupee-sign"></i> वार्षिक उत्पन्न / Annual Income
                                <span style="color: red;">*</span>
                            </label>
                            <input type="number" name="annual_income" class="form-control" 
                                   placeholder="₹ 0" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-users"></i> कुटुंबातील सदस्य / Family Members
                                <span style="color: red;">*</span>
                            </label>
                            <input type="number" name="family_members" class="form-control" 
                                   placeholder="0" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-university"></i> बँक खाते क्रमांक / Bank Account Number
                                <span style="color: red;">*</span>
                            </label>
                            <input type="text" name="bank_account" class="form-control" 
                                   placeholder="0000000000000" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <i class="fas fa-code-branch"></i> IFSC कोड / IFSC Code
                                <span style="color: red;">*</span>
                            </label>
                            <input type="text" name="ifsc_code" class="form-control" 
                                   placeholder="ABCD0123456" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-file-upload"></i> कागदपत्रे / Documents
                            <span style="font-size: 0.875rem; color: var(--text-secondary);">(PDF, JPG, PNG - Max 5MB)</span>
                        </label>
                        <input type="file" name="documents" class="form-control" 
                               accept=".pdf,.jpg,.jpeg,.png">
                        <small style="color: var(--text-secondary); display: block; margin-top: 0.5rem;">
                            आवश्यक कागदपत्रे: <?php echo isset($scheme['required_documents']) ? $scheme['required_documents'] : 'N/A'; ?>
                        </small>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-comment"></i> शेरा / Remarks (Optional)
                        </label>
                        <textarea name="remarks" class="form-control" rows="4" 
                                  placeholder="अतिरिक्त माहिती / Additional information"></textarea>
                    </div>
                </div>
                
                <!-- Scheme Eligibility Info -->
                <div class="form-section fade-in-up" style="background: #fef3c7; border-left: 4px solid #f59e0b;">
                    <h3 style="color: #92400e; border-color: #f59e0b;">
                        <i class="fas fa-info-circle"></i> पात्रता निकष / Eligibility Criteria
                    </h3>
                    <div style="color: #78350f;">
                        <?php echo isset($scheme['eligibility_criteria']) ? nl2br($scheme['eligibility_criteria']) : 'Not specified'; ?>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane"></i>
                        <span>अर्ज सबमिट करा / Submit Application</span>
                    </button>
                    <a href="schemes.php" class="btn btn-outline btn-lg">
                        <i class="fas fa-arrow-left"></i>
                        <span>मागे जा / Go Back</span>
                    </a>
                </div>
                
            </form>
            <?php endif; ?>
            
        </div>
    </div>
    
    <?php include '../includes/footer.php'; ?>
    
    <script src="../assets/js/main.js"></script>
    
</body>
</html>
