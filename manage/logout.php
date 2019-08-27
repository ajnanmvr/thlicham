<?php
require_once('includes/init.php');

$session->logout();
redirect("http://".$_SERVER['HTTP_HOST']."/manage/login.php");

?>