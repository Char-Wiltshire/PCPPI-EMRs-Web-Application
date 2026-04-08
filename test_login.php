<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// Simulate a CSRF token
$_SESSION['csrf_token'] = 'test_token';
$_POST['csrf_token']    = 'test_token';
$_POST['email']         = 'admin@clinic.com';
$_POST['password']      = 'Admin@1234';
$_SERVER['REQUEST_METHOD'] = 'POST';

// Run the login logic
require_once 'api/login.php';
?>