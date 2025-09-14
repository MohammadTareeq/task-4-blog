<?php
session_start();
session_unset();
session_destroy();

// Redirect back to the blog homepage
header("Location: index.php?msg=You+have+been+logged+out");
exit;
