<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/models/product_repo.php';

$action = $_GET['action'] ?? 'list';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postAction = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);

    try {
        if ($postAction === 'save') {
            $data = [
                'category_id' => (int)$_POST['category_id'],
                'code'        => trim($_POST['code']),
                'name'        => trim($_POST['name']),
                'price'       => (float)$_POST['price'],
                'stock'       => (int)$_POST['stock'],
                'status'      => $_POST['status'] === 'inactive' ? 'inactive' : 'active',
            ];

            if ($id > 0) {
                updateProduct($pdo, $id, $data);
            } else {
                createProduct($pdo, $data);
            }
            header('Location: index.php');
            exit;
        }

        if ($postAction === 'toggle_status' && $id > 0) {
            $newStatus = $_POST['status'] === 'inactive' ? 'inactive' : 'active';
            setProductStatus($pdo, $id, $newStatus);
            header('Location: index.php');
            exit;
        }

        if ($postAction === 'delete' && $id > 0) {
            deleteProduct($pdo, $id);
            header('Location: index.php');
            exit;
        }
    } catch (PDOException $e) {
        $error = 'Thao tác thất bại (có thể trùng mã sản phẩm hoặc sản phẩm đang nằm trong đơn hàng).';
    }
}

if ($action === 'create' || $action === 'edit') {
    $categories = getAllCategories($pdo);
    $product = [
        'id' => 0, 'category_id' => '', 'code' => '',
        'name' => '', 'price' => 0, 'stock' => 0, 'status' => 'active'
    ];
    if ($action === 'edit' && isset($_GET['id'])) {
        $found = getProductById($pdo, (int)$_GET['id']);
        if ($found) $product = $found;
    }
    require __DIR__ . '/views/form.php';
} else {
    $products = getAllProducts($pdo);
    require __DIR__ . '/views/list.php';
}