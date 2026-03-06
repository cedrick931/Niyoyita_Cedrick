<?php
// Niyoyita Cedrick - L4 SWD
session_start();
session_destroy();
header("Location: login.php");
exit();
?>