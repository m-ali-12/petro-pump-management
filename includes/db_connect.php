<?php
$host = "localhost";
$db_name = "dbia2xhq3p062d";
$username = "uaudzjwivrxx2";
$password = "Desired@671!"; // Agar password hai to yahan likhein

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    // Error mode set karna taake koi galti ho to pata chalay
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Default fetch mode as Associative Array
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>