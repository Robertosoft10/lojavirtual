<?php
session_start();
session_unset();
session_destroy();
header("Cache-Control: no-cache, must-revalidate");

header('location: /../lojavirtual/index.php');
exit;
?>