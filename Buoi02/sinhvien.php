<?php
$students = [
    ["name" => "Nguyễn Mỹ Uyên", "class" => "CNTTD2025B", "a11" => 8.5, "a12" => 9.0, "a2" => 8.0],
    ["name" => "Phạm Thị Hải Én", "class" => "CNTTD2025B", "a11" => 7.0, "a12" => 8, "a2" => 7.5],
    ["name" => "Khuất Hằng Phưn", "class" => "CNTTD2025A", "a11" => 5.0, "a12" => 5.5, "a2" => 6.0],
    ["name" => "Nguyễn Đức Quý Quân", "class" => "CNTTD2025B", "a11" => 4.0, "a12" => 3.5, "a2" => 4.5],
    ["name" => "Nguyễn Thị Thu Hìn", "class" => "CNTTD2025B", "a11" => 9.0, "a12" => 8.0, "a2"  => 7.0],
];
function tinhDiemTongKet($a11, $a12, $a2) {
    return round($a11 * 0.3 + $a12 * 0.3 + $a2 * 0.4, 2);
}
function phanLoai($diemTK) {
    if ($diemTK >= 8) {
        return "Giỏi";
    } elseif ($diemTK >= 6.5) {
        return "Khá";
    } elseif ($diemTK >= 5) {
        return "Trung bình";
    } else {
        return "Yếu";
    }
}
$errors = [];
$ketQuaForm = null;

$name = "";
$class = "";
$a11 = "";
$a12 = "";
$a2 = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = trim($_POST["name"] ?? "");
    $class = trim($_POST["class"] ?? "");
    $a11   = trim($_POST["a11"] ?? "");
    $a12   = trim($_POST["a12"] ?? "");
    $a2    = trim($_POST["a2"] ?? "");

    if ($name === "") {
        $errors[] = "Vui lòng nhập tên sinh viên.";
    }
    if ($class === "") {
        $errors[] = "Vui lòng nhập lớp.";
    }

    if ($a11 === "" || !is_numeric($a11) || $a11 < 0 || $a11 > 10) {
        $errors[] = "Điểm A11 phải là số từ 0 đến 10.";
    }
    if ($a12 === "" || !is_numeric($a12) || $a12 < 0 || $a12 > 10) {
        $errors[] = "Điểm A12 phải là số từ 0 đến 10.";
    }
    if ($a2 === "" || !is_numeric($a2) || $a2 < 0 || $a2 > 10) {
        $errors[] = "Điểm A2 phải là số từ 0 đến 10.";
    }

    if (empty($errors)) {
        $diemTK = tinhDiemTongKet((float)$a11, (float)$a12, (float)$a2);
        $xepLoai = phanLoai($diemTK);
        $ketQuaForm = [
            "name" => $name,
            "class" => $class,
            "diemTK" => $diemTK,
            "xepLoai" => $xepLoai
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý điểm sinh viên</title>
</head>
<body>
    <h2>Danh sách sinh viên</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>STT</th>
                <th>Tên sinh viên</th>
                <th>Lớp</th>
                <th>Điểm A11 (30%)</th>
                <th>Điểm A12 (30%)</th>
                <th>Điểm A2 (40%)</th>
                <th>Điểm tổng kết</th>
                <th>Phân loại</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $index => $sv): 
                $diemTK = tinhDiemTongKet($sv["a11"], $sv["a12"], $sv["a2"]);
                $xepLoai = phanLoai($diemTK);
            ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td><?= htmlspecialchars($sv["name"]) ?></td>
                <td><?= htmlspecialchars($sv["class"]) ?></td>
                <td><?= $sv["a11"] ?></td>
                <td><?= $sv["a12"] ?></td>
                <td><?= $sv["a2"] ?></td>
                <td><strong><?= $diemTK ?></strong></td>
                <td><?= $xepLoai ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <hr>

    <h2>Nhập thông tin sinh viên và tính điểm</h2>

    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <strong>Lỗi nhập liệu:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <p>
            <label>Tên sinh viên:</label><br>
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>">
        </p>
        <p>
            <label>Lớp:</label><br>
            <input type="text" name="class" value="<?= htmlspecialchars($class) ?>">
        </p>
        <p>
            <label>Điểm A11 (30%):</label><br>
            <input type="text" name="a11" value="<?= htmlspecialchars($a11) ?>">
        </p>
        <p>
            <label>Điểm A12 (30%):</label><br>
            <input type="text" name="a12" value="<?= htmlspecialchars($a12) ?>">
        </p>
        <p>
            <label>Điểm A2 (40%):</label><br>
            <input type="text" name="a2" value="<?= htmlspecialchars($a2) ?>">
        </p>
        <button type="submit">Tính điểm</button>
    </form>

    <?php if ($ketQuaForm !== null): ?>
        <h3>Kết quả vừa nhập:</h3>
        <ul>
            <li><strong>Tên sinh viên:</strong> <?= htmlspecialchars($ketQuaForm["name"]) ?></li>
            <li><strong>Điểm tổng kết:</strong> <?= $ketQuaForm["diemTK"] ?></li>
            <li><strong>Phân loại:</strong> <?= $ketQuaForm["xepLoai"] ?></li>
        </ul>
    <?php endif; ?>

</body>
</html>