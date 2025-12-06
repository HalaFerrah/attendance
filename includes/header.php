<?php require_once __DIR__.'/../config/app.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title><?= APP_NAME ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<header class="app-header">
  <div class="container">
    <div class="brand">
      <span class="logo-dot"></span>
      <span class="brand-name">Algiers Attendance</span>
    </div>
    <?php include __DIR__.'/nav.php'; ?>
  </div>
</header>
<main class="container">
