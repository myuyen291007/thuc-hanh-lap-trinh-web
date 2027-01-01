<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title><?= $product['id'] > 0 ? 'Sửa' : 'Thêm' ?> sản phẩm</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 320px; padding: 6px; margin-top: 4px; }
        button { margin-top: 16px; padding: 8px 16px; }
    </style>
</head>
<body>
    <h2><?= $product['id'] > 0 ? 'Cập nhật sản phẩm' : 'Thêm sản phẩm mới' ?></h2>

    <form method="POST" action="index.php">
        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">

        <label>Danh mục:</label>
        <select name="category_id" required>
            <option value="">-- Chọn danh mục --</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $product['category_id'] == $c['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Mã sản phẩm (Code):</label>
        <input type="text" name="code" value="<?= htmlspecialchars($product['code']) ?>" required>

        <label>Tên sản phẩm:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>

        <label>Giá bán:</label>
        <input type="number" name="price" step="0.01" min="0" value="<?= $product['price'] ?>" required>

        <label>Tồn kho:</label>
        <input type="number" name="stock" min="0" value="<?= $product['stock'] ?>" required>

        <label>Trạng thái:</label>
        <select name="status">
            <option value="active" <?= $product['status'] === 'active' ? 'selected' : '' ?>>Đang bán (active)</option>
            <option value="inactive" <?= $product['status'] === 'inactive' ? 'selected' : '' ?>>Đã khóa (inactive)</option>
        </select>

        <br>
        <button type="submit">Lưu lại</button>
        <a href="index.php">Quay lại</a>
    </form>
</body>
</html>