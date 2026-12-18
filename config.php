<?php

define('DB_File',  'config/db.php');
define('AUTH_File', 'config/auth.php');
define('HEADER_FILE',  'includes/header.php');
define('SIDEBAR_FILE',  'includes/sidebar.php');


define('LOGIN_PAGE',  'index.php');
define('CONTACT_PAGE',  'contact.php');



define('SESSION_USER',  'userid');


ini_set('session.cookie_samesite', 'Lax');



session_start();




if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}