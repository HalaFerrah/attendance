<?php require_once __DIR__.'/../includes/auth.php'; require_login();
$u = user();
if ($u['role']==='student') header('Location: '.BASE_URL.'/student/home.php');
elseif ($u['role']==='professor') header('Location: '.BASE_URL.'/professor/home.php');
elseif ($u['role']==='admin') header('Location: '.BASE_URL.'/admin/home.php');
else header('Location: '.BASE_URL.'/index.php?err=login_required');
