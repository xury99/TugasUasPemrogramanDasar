<?php 
//set session
session_start();
$_SESSION = [];
session_unset();
session_destroy();

header("Location: ./halamanUtama/index.php");
exit;
?>