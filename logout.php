<?php
session_start();
$_SESSION = [];       // clear the stored data
session_destroy();    // end the session
header('Location: index.html');
exit;
