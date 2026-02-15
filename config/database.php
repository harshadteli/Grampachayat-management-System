<?php
/**
 * Database Configuration
 * ग्रामपंचायत व्यवस्थापन प्रणाली - ठिकपुरली
 */

// Database credentials
define('DB_HOST', 'sql302.infinityfree.com');
define('DB_USER', 'if0_41164754');
define('DB_PASS', 'BU7AvbpOqln1');
define('DB_NAME', 'if0_41164754_grampanchayat_thikpurli');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for Marathi support
$conn->set_charset("utf8mb4");

// Timezone
date_default_timezone_set('Asia/Kolkata');

?>
