<?php
require_once __DIR__.'/../includes/auth.php';
$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');
if (!$username || !$password) {
    header('Location: '.BASE_URL.'/index.php?err=missing');
    exit;
}
if (login($username, $password)) {
    header('Location: '.BASE_URL.'/dashboard.php');
} else {
    header('Location: '.BASE_URL.'/index.php?err=invalid');
}
