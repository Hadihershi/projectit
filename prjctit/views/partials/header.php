<?php require_once __DIR__ . '/../../config/config.php'; require_once __DIR__ . '/../../core/security.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0b0c10">
  <title><?= sanitize_output(SITE_NAME) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    [data-reveal]{opacity:0; transform: translateY(12px); transition: opacity .6s ease, transform .6s ease;}
    .reveal-in{opacity:1; transform: translateY(0)}
  </style>
</head>
<body>
  <header class="header">
    <div class="container nav">
      <a href="index.php" class="brand">
        <span class="logo"></span>
        <span>Aurora Luxe</span>
      </a>
      <nav class="nav-links">
        <a href="index.php?p=home">Home</a>
        <a href="index.php?p=category">Categories</a>
        <a href="index.php?p=cart">Cart</a>
        <a href="index.php?p=profile">Account</a>
        <a href="index.php?p=admin">Admin</a>
      </nav>
    </div>
  </header>
  <main class="container">


