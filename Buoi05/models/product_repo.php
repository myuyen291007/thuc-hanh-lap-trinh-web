<?php
function getAllCategories(PDO $pdo): array {
    return $pdo->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
}

function getAllProducts(PDO $pdo): array {
    $sql = "SELECT p.*, c.name AS category_name
            FROM products p
            JOIN categories c ON c.id = p.category_id
            ORDER BY p.id DESC";
    return $pdo->query($sql)->fetchAll();
}

function getProductById(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function createProduct(PDO $pdo, array $data): bool {
    $sql = "INSERT INTO products (category_id, code, name, price, stock, status)
            VALUES (:category_id, :code, :name, :price, :stock, :status)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':category_id' => $data['category_id'],
        ':code'        => $data['code'],
        ':name'        => $data['name'],
        ':price'       => $data['price'],
        ':stock'       => $data['stock'],
        ':status'      => $data['status'],
    ]);
}

function updateProduct(PDO $pdo, int $id, array $data): bool {
    $sql = "UPDATE products
            SET category_id = :category_id, code = :code, name = :name,
                price = :price, stock = :stock, status = :status
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([
        ':id'          => $id,
        ':category_id' => $data['category_id'],
        ':code'        => $data['code'],
        ':name'        => $data['name'],
        ':price'       => $data['price'],
        ':stock'       => $data['stock'],
        ':status'      => $data['status'],
    ]);
}

function setProductStatus(PDO $pdo, int $id, string $status): bool {
    $stmt = $pdo->prepare("UPDATE products SET status = :status WHERE id = :id");
    return $stmt->execute([':status' => $status, ':id' => $id]);
}

function deleteProduct(PDO $pdo, int $id): bool {
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = :id");
    return $stmt->execute([':id' => $id]);
}