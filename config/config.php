<?php
/**
 * System Configuration
 * ग्रामपंचायत व्यवस्थापन प्रणाली
 */

// System Settings
define('SITE_NAME', 'ग्रामपंचायत ठिकपुरली');
define('SITE_NAME_EN', 'Grampanchayat Thikpurli');
define('SITE_URL', 'http://localhost/Grampachayat/');
define('ADMIN_URL', SITE_URL . 'admin/');

// File Upload Settings
define('UPLOAD_PATH', $_SERVER['DOCUMENT_ROOT'] . '/Grampachayat/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx']);

// Pagination
define('RECORDS_PER_PAGE', 10);

// Session Settings
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 for HTTPS

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
require_once __DIR__ . '/database.php';

// Include helper functions
require_once __DIR__ . '/../includes/functions.php';
?>
