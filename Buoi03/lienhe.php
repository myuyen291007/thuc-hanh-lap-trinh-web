<?php
$errors = [];
$success = null;

$topics = [
    'Hỗ trợ kỹ thuật',
    'Tư vấn học tập',
    'Góp ý sản phẩm',
    'Báo lỗi giao diện',
    'Đăng ký thực tập / Trợ giảng',
    'Hợp tác dự án',
    'Thủ tục hành chính',
    'Tài khoản & đăng nhập',
    'Thanh toán & học phí',
    'Khác'
];

$old = [
    'name'    => '',
    'email'   => '',
    'topic'   => $topics[0],
    'message' => ''
];

// Cấu hình upload ảnh
$maxFileSize = 2 * 1024 * 1024; // 2MB
$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
$allowedMimeTypes = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp'
];
$uploadDir = __DIR__ . '/uploads';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name']    = trim($_POST['name'] ?? '');
    $old['email']   = trim($_POST['email'] ?? '');
    $old['topic']   = trim($_POST['topic'] ?? $topics[0]);
    $old['message'] = trim($_POST['message'] ?? '');

    // 1. Validate họ tên, email, chủ đề, nội dung
    if ($old['name'] === '') {
        $errors[] = 'Vui lòng nhập họ tên.';
    }

    if ($old['email'] === '') {
        $errors[] = 'Vui lòng nhập email.';
    } elseif (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email không đúng định dạng.';
    }

    if (!in_array($old['topic'], $topics, true)) {
        $errors[] = 'Chủ đề không hợp lệ.';
    }

    if ($old['message'] === '') {
        $errors[] = 'Vui lòng nhập nội dung.';
    }

    // 2. Validate upload ảnh đại diện
    $uploadedFile = $_FILES['avatar'] ?? null;
    $savedRelativePath = null;

    if (!$uploadedFile || $uploadedFile['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Vui lòng chọn ảnh đại diện.';
    } elseif ($uploadedFile['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'Tải ảnh lên thất bại (mã lỗi: ' . (int)$uploadedFile['error'] . ').';
    } else {
        if ($uploadedFile['size'] <= 0 || $uploadedFile['size'] > $maxFileSize) {
            $errors[] = 'Kích thước ảnh tối đa là 2MB.';
        }

        $ext = strtolower(pathinfo($uploadedFile['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExtensions, true)) {
            $errors[] = 'Chỉ cho phép định dạng ảnh: JPG, JPEG, PNG, WEBP.';
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($uploadedFile['tmp_name']);
        if (!isset($allowedMimeTypes[$mimeType])) {
            $errors[] = 'MIME type của file không hợp lệ (không phải ảnh được phép).';
        }

        $imageInfo = @getimagesize($uploadedFile['tmp_name']);
        if ($imageInfo === false) {
            $errors[] = 'File tải lên không phải là ảnh hợp lệ.';
        }

        if (empty($errors)) {
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $safeExt = $allowedMimeTypes[$mimeType];
            $newFileName = 'avatar_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $safeExt;
            $destination = $uploadDir . '/' . $newFileName;

            if (!move_uploaded_file($uploadedFile['tmp_name'], $destination)) {
                $errors[] = 'Không thể lưu ảnh vào thư mục uploads.';
            } else {
                $savedRelativePath = 'uploads/' . $newFileName;
            }
        }
    }

    // 3. Nếu toàn bộ hợp lệ -> thông báo thành công
    if (empty($errors)) {
        $success = [
            'name'    => $old['name'],
            'email'   => $old['email'],
            'topic'   => $old['topic'],
            'message' => $old['message'],
            'avatar'  => $savedRelativePath
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liên hệ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="contact-card">
        <h2>Liên hệ</h2>
        <p class="subtitle">Vui lòng nhập đầy đủ thông tin bên dưới.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert-error">
                <strong>Vui lòng kiểm tra lại:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($success !== null): ?>
            <div class="alert-success">
                <h3>Gửi liên hệ thành công!</h3>
                <p><strong>Họ tên:</strong> <?= htmlspecialchars($success['name'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($success['email'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Chủ đề:</strong> <?= htmlspecialchars($success['topic'], ENT_QUOTES, 'UTF-8') ?></p>
                <p><strong>Nội dung:</strong> <?= nl2br(htmlspecialchars($success['message'], ENT_QUOTES, 'UTF-8')) ?></p>
                <p><strong>Ảnh đại diện:</strong></p>
                <img src="<?= htmlspecialchars($success['avatar'], ENT_QUOTES, 'UTF-8') ?>" alt="Ảnh đại diện" class="avatar-preview">
            </div>
        <?php endif; ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="name">Họ tên (*)</label>
                <input id="name" type="text" name="name" value="<?= htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập họ tên...">
            </div>

            <div class="form-group">
                <label for="email">Email (*)</label>
                <input id="email" type="text" name="email" value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>" placeholder="example@edu.vn">
            </div>

            <div class="form-group">
                <label for="topic">Chủ đề (*)</label>
                <select id="topic" name="topic">
                    <?php foreach ($topics as $t): ?>
                        <option value="<?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?>" <?= $old['topic'] === $t ? 'selected' : '' ?>>
                            <?= htmlspecialchars($t, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="message">Nội dung (*)</label>
                <textarea id="message" name="message" rows="5" placeholder="Nhập nội dung liên hệ..."><?= htmlspecialchars($old['message'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <div class="form-group">
                <label for="avatar">Ảnh đại diện (JPG, PNG, WEBP - tối đa 2MB) (*)</label>
                <input id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
            </div>

            <button type="submit" class="btn-submit">Gửi liên hệ</button>
        </form>
    </div>
</body>
</html>