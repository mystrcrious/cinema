<?php
// logout.php
require_once 'data.php';
session_destroy();
header('Location: index.php');
exit;
