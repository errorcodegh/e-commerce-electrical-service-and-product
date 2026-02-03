<?php
session_start();

// Destroy all session data
session_unset(); 
session_destroy();

// Prevent browser caching old session
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Location: product.php");
exit;
?>


