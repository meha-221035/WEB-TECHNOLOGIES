<?php
if (isset($_GET['code'])) {
    echo "<h2>✅ GitHub Login Successful</h2>";
    echo "<p>OAuth code received.</p>";
} else {
    echo "<h2>❌ GitHub Login Failed</h2>";
}
?>

