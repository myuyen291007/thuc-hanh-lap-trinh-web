<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>MiniShop - Quản lý sản phẩm</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f4f4f4; }
        .actions { display: flex; gap: 6px; }
        .error { color: red; margin-top: 10px; }
        .inactive { color: #888; }
    </style>
</head>
<body>
    <h2>Danh sách sản phẩm (MiniShop)</h2>
    <a href="index.php?action=create">+ Thêm sản phẩm mới</a>

    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Tồn kho</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr class="<?= $p['status'] === 'inactive' ? 'inactive' : '' ?>">
                <td><?= $p['id'] ?></td>
                <td><?= htmlspecialchars($p['code']) ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['category_name']) ?></td>
                <td><?= number_format($p['price'], 0, ',', '.') ?> đ</td>
                <td><?= $p['stock'] ?></td>
                <td><?= $p['status'] === 'active' ? 'Đang bán' : 'Đã khóa' ?></td>
                <td class="actions">
                    <a href="index.php?action=edit&id=<?= $p['id'] ?>">Sửa</a>

                    <form method="POST" action="index.php" style="display:inline;">
                        <input type="hidden" name="action" value="toggle_status">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <input type="hidden" name="status" value="<?= $p['status'] === 'active' ? 'inactive' : 'active' ?>">
                        <button type="submit">
                            <?= $p['status'] === 'active' ? 'Khóa' : 'Mở khóa' ?>
                        </button>
                    </form>

                    <form method="POST" action="index.php" style="display:inline;"
                          onsubmit="return confirm('Bạn chắc chắn muốn xóa sản phẩm này?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $p['id'] ?>">
                        <button type="submit">Xóa</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>