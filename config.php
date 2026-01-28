<?php

session_start();

// Agar user login nahi hai aur login page par bhi nahi hai, to wapis bhej do
if (!isset($_SESSION['admin_logged_in']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: /login.php");
    exit;
}

// Database Settings
define('DB_HOST', 'localhost'); // Aksar hosting providers 'localhost' hi use karte hain
define('DB_NAME', 'dbia2xhq3p062d'); // Aapka Database Name
define('DB_USER', 'uaudzjwivrxx2'); // Aapka Database Username
define('DB_PASS', 'Desired@671!');   // Aapka Database Password

// Pump Information
define('PUMP_NAME', 'Al-Madina Petroleum');
define('CURRENCY', 'RS');

// Global Rates
$global_rates = [
    'petrol' => 285.50,
    'diesel' => 295.20,
    'hi_octane' => 310.00
];

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>