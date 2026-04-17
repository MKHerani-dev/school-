
<?php
define('DB_HOST', 'sql202.infinityfree.com');
define('DB_USER', 'if0_41659881');
define('DB_PASS', 'bjKfih1ZSQ58');
define('DB_NAME', 'if0_41659881_school');
 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}
 
function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    return true;
}
 
function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}
 
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}
 
function validate_phone($phone) {
    return preg_match('/^[0-9+\-\s()]{7,20}$/', $phone);
}
 
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
 
if ($conn->connect_error) {
    error_log("DB Connection failed: " . $conn->connect_error);
    die("<p style='text-align:center;padding:50px;font-family:sans-serif;color:red;'>
         ⚠️ Database connection error. Please try again later.<br>
         <small>(Contact: info@eliteacademy.edu)</small>
         </p>");
}
 
$conn->set_charset("utf8mb4");
?>