<?php
require "session.php";

// Destroy all session data
session_destroy();
session_unset();

// Redirect to login page
header('Location: login.php');
exit;
?>