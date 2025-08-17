<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/security.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../core/auth.php';
require_once __DIR__ . '/../core/catalog.php';

// Simple front controller router
$route = $_GET['p'] ?? 'home';

function render(string $view, array $params = []): void {
  extract($params);
  include __DIR__ . '/../views/partials/header.php';
  include __DIR__ . '/../views/' . $view . '.php';
  include __DIR__ . '/../views/partials/footer.php';
}

switch ($route) {
  case 'home':
    render('home');
    break;
  case 'category':
    render('category');
    break;
  case 'product':
    render('product');
    break;
  case 'cart':
    render('cart');
    break;
  case 'checkout':
    render('checkout');
    break;
  case 'login':
    render('auth/login');
    break;
  case 'register':
    render('auth/register');
    break;
  case 'profile':
    render('account/profile');
    break;
  case 'orders':
    render('account/orders');
    break;
  case 'admin':
    render('admin/dashboard');
    break;
  case 'admin_products':
    render('admin/products');
    break;
  case 'admin_categories':
    render('admin/categories');
    break;
  case 'admin_orders':
    require_admin();
    $orders = get_orders();
    render('admin/orders', ['orders' => $orders]);
    break;
  case 'admin_product_create':
    verify_csrf_or_die($_POST['csrf'] ?? null);
    require_admin();
    create_product([
      'category_id' => !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null,
      'title' => $_POST['title'] ?? '',
      'description' => $_POST['description'] ?? '',
      'price' => (float)($_POST['price'] ?? 0),
      'stock' => (int)($_POST['stock'] ?? 0),
      'image_url' => $_POST['image_url'] ?? '',
      'rating' => (float)($_POST['rating'] ?? 5)
    ]);
    redirect('index.php?p=admin_products');
    break;
  case 'admin_product_delete':
    verify_csrf_or_die($_POST['csrf'] ?? null);
    require_admin();
    delete_product((int)($_POST['id'] ?? 0));
    redirect('index.php?p=admin_products');
    break;
  case 'admin_category_create':
    verify_csrf_or_die($_POST['csrf'] ?? null);
    require_admin();
    create_category($_POST['name'] ?? '', $_POST['slug'] ?? '');
    redirect('index.php?p=admin_categories');
    break;
  case 'admin_category_delete':
    verify_csrf_or_die($_POST['csrf'] ?? null);
    require_admin();
    delete_category((int)($_POST['id'] ?? 0));
    redirect('index.php?p=admin_categories');
    break;
  case 'login_submit':
    verify_csrf_or_die($_POST['csrf'] ?? null);
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $user = find_user_by_email($email);
    if ($user && password_verify_strong($password, $user['password_hash'])) {
      login_user($user);
      redirect('index.php?p=profile');
    }
    redirect('index.php?p=login');
    break;
  case 'register_submit':
    verify_csrf_or_die($_POST['csrf'] ?? null);
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    if ($name && $email && $password) {
      create_user($name, $email, $password);
      $user = find_user_by_email($email);
      if ($user) { login_user($user); }
      redirect('index.php?p=profile');
    }
    redirect('index.php?p=register');
    break;
  case 'logout':
    logout_user();
    redirect('index.php');
    break;
  case 'checkout_submit':
    verify_csrf_or_die($_POST['csrf'] ?? null);
    $payment = $_POST['payment'] ?? 'visa';
    // Client should submit items; fallback to empty
    $items = json_decode($_POST['items'] ?? '[]', true) ?: [];
    $user = current_user();
    $orderId = create_order($user['id'] ?? null, $payment, $items);
    redirect('index.php?p=orders');
    break;
  default:
    http_response_code(404);
    render('404');
}


