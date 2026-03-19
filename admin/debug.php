<?php
echo "<h3>Cookie Debug</h3>";
echo "<pre>Cookies: ";
print_r($_COOKIE);
echo "</pre>";

echo "<pre>Session: ";
session_start();
print_r($_SESSION);
echo "</pre>";

if (isset($_COOKIE['NEWS_REMEMBER'])) {
    echo "<p>NEWS_REMEMBER cookie is set: " . $_COOKIE['NEWS_REMEMBER'] . "</p>";
} else {
    echo "<p>NEWS_REMEMBER cookie is NOT set.</p>";
}

echo "<p>Server PHP_SELF: " . $_SERVER['PHP_SELF'] . "</p>";
echo "<p>Basename: " . basename($_SERVER['PHP_SELF']) . "</p>";
?>
<a href="login.php">Go to Login</a> | <a href="index.php">Go to Admin Index</a>