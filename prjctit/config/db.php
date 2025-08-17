<?php
require_once __DIR__ . '/config.php';

function get_db_connection(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) {
    return $pdo;
  }

  $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
  $options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ];

  try {
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
  } catch (PDOException $e) {
    if (APP_ENV === 'development') {
      die('Database connection failed: ' . $e->getMessage());
    }
    http_response_code(500);
    die('Internal Server Error');
  }

  return $pdo;
}


