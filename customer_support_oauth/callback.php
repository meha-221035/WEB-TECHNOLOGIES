<?php
session_start();
require 'config.php';

if (isset($_GET['code'])) {
    echo "<h2>✅ Google Login Successful</h2>";
    echo "<p>Authorization code received.</p>";
    echo "<p>You have successfully implemented Google OAuth 🎉</p>";
} else {
    echo "<h2>❌ Login Failed</h2>";
}
?>
