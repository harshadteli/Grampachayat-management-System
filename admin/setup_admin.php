<?php
// Quick admin user setup script
require_once '../config/database.php';

echo "<h2>Admin User Setup</h2>";

// Check if admin user exists
$check_query = "SELECT * FROM users WHERE email = 'admin@thikpurli.gov.in'";
$result = mysqli_query($conn, $check_query);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<p style='color: green;'>✅ Admin user already exists!</p>";
    
    $admin = mysqli_fetch_assoc($result);
    echo "<h3>Admin Details:</h3>";
    echo "<ul>";
    echo "<li>Email: " . $admin['email'] . "</li>";
    echo "<li>Full Name: " . $admin['full_name'] . "</li>";
    echo "<li>Role: " . $admin['role'] . "</li>";
    echo "<li>Status: " . $admin['status'] . "</li>";
    echo "</ul>";
    
    echo "<hr>";
    echo "<h3>Reset Admin Password</h3>";
    echo "<p>Click button below to reset admin password to: <strong>admin123</strong></p>";
    echo "<form method='POST'>";
    echo "<button type='submit' name='reset_password' style='padding: 10px 20px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer;'>Reset Password to admin123</button>";
    echo "</form>";
} else {
    echo "<p style='color: orange;'>⚠️ Admin user does not exist. Creating now...</p>";
    
    // Create admin user
    $password_hash = password_hash('admin123', PASSWORD_BCRYPT);
    $insert_query = "INSERT INTO users (full_name, email, phone, password, role, status) VALUES 
                     ('Admin User', 'admin@thikpurli.gov.in', '9876543210', '$password_hash', 'admin', 'active')";
    
    if (mysqli_query($conn, $insert_query)) {
        echo "<p style='color: green;'>✅ Admin user created successfully!</p>";
        echo "<h3>Login Credentials:</h3>";
        echo "<ul>";
        echo "<li>Email: <strong>admin@thikpurli.gov.in</strong></li>";
        echo "<li>Password: <strong>admin123</strong></li>";
        echo "</ul>";
        echo "<a href='../pages/login.php' style='display: inline-block; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px;'>Go to Login Page</a>";
    } else {
        echo "<p style='color: red;'>❌ Error creating admin user: " . mysqli_error($conn) . "</p>";
    }
}

// Handle password reset
if (isset($_POST['reset_password'])) {
    $new_password_hash = password_hash('admin123', PASSWORD_BCRYPT);
    $update_query = "UPDATE users SET password = '$new_password_hash' WHERE email = 'admin@thikpurli.gov.in'";
    
    if (mysqli_query($conn, $update_query)) {
        echo "<p style='color: green;'>✅ Password reset successfully! New password: <strong>admin123</strong></p>";
        echo "<a href='../pages/login.php' style='display: inline-block; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px;'>Go to Login Page</a>";
    } else {
        echo "<p style='color: red;'>❌ Error resetting password: " . mysqli_error($conn) . "</p>";
    }
}

mysqli_close($conn);
?>
