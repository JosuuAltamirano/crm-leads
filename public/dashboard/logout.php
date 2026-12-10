<?php
require_once __DIR__ . '/../../config/bootstrap.php';

// Buidem i destruïm la sessió. La cookie «recorda'm» es manté: només omple el nom al login.
$_SESSION = [];
session_destroy();

header('Location: login.php');
exit;
