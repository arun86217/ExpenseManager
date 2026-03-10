<?php

session_start();

$current = basename($_SERVER['PHP_SELF']);

$public_pages = [
'login.php',
'registration.php',
];

/* user logged in */

if (isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0) {

    if (in_array($current, $public_pages)) {

        header('Location: ./');
        exit;

    }

}

/* user not logged in */

if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] <= 0) {

    if (!in_array($current, $public_pages)) {

        header('Location: ./login.php');
        exit;

    }

}
