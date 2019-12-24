<?php

define('DS', DIRECTORY_SEPARATOR);
define('SITE_ROOT', $_SERVER['DOCUMENT_ROOT'].DS.'manage');

require_once('classes/config.php');
require_once('classes/database.php');
require_once('classes/model.php');
require_once('classes/user.php');
require_once('classes/session.php');
require_once('classes/subscriber.php');
require_once('classes/subscription.php');
require_once('classes/dispatch.php');
require_once('classes/pincode.php');
require_once('classes/institution.php');
require_once('classes/issue.php');
require_once('classes/pagination.php');
require_once('functions.php');

?>