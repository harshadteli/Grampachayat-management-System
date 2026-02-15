<?php
/**
 * Helper Functions
 * ग्रामपंचायत व्यवस्थापन प्रणाली
 */

/**
 * Sanitize input data
 */
function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return mysqli_real_escape_string($conn, $data);
}

/**
 * Check if user is logged in
 */
function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . SITE_URL . 'pages/login.php');
        exit();
    }
}

/**
 * Check if user is admin
 */
function check_admin() {
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        header('Location: ' . SITE_URL . 'pages/login.php');
        exit();
    }
}

/**
 * Upload file
 */
function upload_file($file, $folder = 'attachments') {
    $target_dir = UPLOAD_PATH . $folder . '/';
    
    // Create directory if not exists
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Check file size
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds 5MB limit'];
    }
    
    // Check file extension
    if (!in_array($file_extension, ALLOWED_EXTENSIONS)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return ['success' => true, 'filename' => $folder . '/' . $new_filename];
    } else {
        return ['success' => false, 'message' => 'File upload failed'];
    }
}

/**
 * Generate unique application number
 */
function generate_application_number($prefix = 'APP') {
    return $prefix . date('Ymd') . rand(1000, 9999);
}

/**
 * Format date in Indian format
 */
function format_date($date, $format = 'd-m-Y') {
    return date($format, strtotime($date));
}

/**
 * Get time ago
 */
function time_ago($datetime) {
    $time = strtotime($datetime);
    $time_diff = time() - $time;
    
    if ($time_diff < 60) {
        return $time_diff . ' सेकंद पूर्वी';
    } elseif ($time_diff < 3600) {
        return floor($time_diff / 60) . ' मिनिटे पूर्वी';
    } elseif ($time_diff < 86400) {
        return floor($time_diff / 3600) . ' तास पूर्वी';
    } else {
        return floor($time_diff / 86400) . ' दिवस पूर्वी';
    }
}

/**
 * Send JSON response
 */
function json_response($success, $message, $data = null) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ], JSON_UNESCAPED_UNICODE);
    exit();
}

/**
 * Get current logged in user data
 */
function get_logged_in_user() {
    global $conn;
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    
    $user_id = $_SESSION['user_id'];
    $query = "SELECT * FROM users WHERE id = $user_id";
    $result = mysqli_query($conn, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

/**
 * Get citizen by user ID
 */
function get_citizen_by_user_id($user_id) {
    global $conn;
    $query = "SELECT * FROM citizens WHERE user_id = $user_id";
    $result = mysqli_query($conn, $query);
    return mysqli_fetch_assoc($result);
}
?>
