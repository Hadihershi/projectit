<?php
require_once __DIR__ . '/../config/db.php';

function get_categories(): array {
  $pdo = get_db_connection();
  $sql = 'SELECT id, name, slug FROM categories ORDER BY name ASC';
  return $pdo->query($sql)->fetchAll();
}

function create_category(string $name, string $slug): int {
  $pdo = get_db_connection();
  $stmt = $pdo->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)');
  $stmt->execute([$name, $slug]);
  return (int)$pdo->lastInsertId();
}

function delete_category(int $id): void {
  $pdo = get_db_connection();
  $stmt = $pdo->prepare('DELETE FROM categories WHERE id = ?');
  $stmt->execute([$id]);
}

function get_products(?int $categoryId = null, int $limit = 24): array {
  $pdo = get_db_connection();
  if ($categoryId) {
    $stmt = $pdo->prepare('SELECT p.id, p.title, p.price, p.image_url, p.rating FROM products p WHERE p.category_id = ? ORDER BY p.created_at DESC LIMIT ?');
    $stmt->bindValue(1, $categoryId, PDO::PARAM_INT);
    $stmt->bindValue(2, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
  }
  $stmt = $pdo->prepare('SELECT id, title, price, image_url, rating FROM products ORDER BY created_at DESC LIMIT ?');
  $stmt->bindValue(1, $limit, PDO::PARAM_INT);
  $stmt->execute();
  return $stmt->fetchAll();
}

function get_product_by_id(int $id): ?array {
  $pdo = get_db_connection();
  $stmt = $pdo->prepare('SELECT id, title, description, price, stock, image_url, rating FROM products WHERE id = ?');
  $stmt->execute([$id]);
  $p = $stmt->fetch();
  return $p ?: null;
}

function create_product(array $data): int {
  $pdo = get_db_connection();
  $stmt = $pdo->prepare('INSERT INTO products (category_id, title, description, price, stock, image_url, rating) VALUES (?, ?, ?, ?, ?, ?, ?)');
  $stmt->execute([
    $data['category_id'], $data['title'], $data['description'], $data['price'], $data['stock'], $data['image_url'], $data['rating'] ?? 5
  ]);
  return (int)$pdo->lastInsertId();
}

function delete_product(int $id): void {
  $pdo = get_db_connection();
  $stmt = $pdo->prepare('DELETE FROM products WHERE id = ?');
  $stmt->execute([$id]);
}

function get_orders(): array {
  $pdo = get_db_connection();
  $sql = 'SELECT id, user_id, total_amount, payment_method, status, created_at FROM orders ORDER BY created_at DESC LIMIT 200';
  return $pdo->query($sql)->fetchAll();
}

function get_orders_for_user(int $userId): array {
  $pdo = get_db_connection();
  $stmt = $pdo->prepare('SELECT id, total_amount, payment_method, status, created_at FROM orders WHERE user_id = ? ORDER BY created_at DESC');
  $stmt->execute([$userId]);
  return $stmt->fetchAll();
}

function create_order(?int $userId, string $paymentMethod, array $items): int {
  $pdo = get_db_connection();
  $pdo->beginTransaction();
  try {
    $total = 0.0;
    foreach ($items as $i) { $total += ((float)$i['price']) * ((int)$i['qty']); }
    $stmt = $pdo->prepare('INSERT INTO orders (user_id, total_amount, payment_method, status) VALUES (?, ?, ?, ?)');
    $stmt->execute([$userId, $total, $paymentMethod, 'processing']);
    $orderId = (int)$pdo->lastInsertId();
    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, title, price, quantity) VALUES (?, ?, ?, ?, ?)');
    $stockStmt = $pdo->prepare('UPDATE products SET stock = GREATEST(stock - ?, 0) WHERE id = ?');
    foreach ($items as $i) {
      $itemStmt->execute([$orderId, (int)($i['id'] ?? 0), $i['title'] ?? '', (float)$i['price'], (int)$i['qty']]);
      if (!empty($i['id'])) {
        $stockStmt->execute([(int)$i['qty'], (int)$i['id']]);
      }
    }
    $pdo->commit();
    return $orderId;
  } catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
  }
}


