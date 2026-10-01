<?php

require_once "includes/security.php";

$_SESSION = [];

session_destroy();

header("Location: login.php");

exit;
?>