<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'C:/xampp/htdocs/emr_webapp/config.php';

// Replace these with your actual signup email and password
$email    = 'your_email@here.com';
$password = 'your_password_here';

$db   = getDB();
$stmt = $db->prepare('SELECT id, full_name, password, is_approved, login_attempts, locked_until FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user) {
    echo "❌ User not found in database.";
} else {
    echo "✅ User found: " . $user['full_name'] . "<br>";
    echo "is_approved: "   . $user['is_approved']    . "<br>";
    echo "login_attempts: ". $user['login_attempts']  . "<br>";
    echo "locked_until: "  . $user['locked_until']    . "<br>";

    if (password_verify($password, $user['password'])) {
        echo "✅ Password matches!";
    } else {
        echo "❌ Password does NOT match the hash in the database.";
    }
}
?>