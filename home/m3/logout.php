<?php
session_start();
session_unset();
session_destroy();
header("Location: index.php?page=m3");
exit;
?>
