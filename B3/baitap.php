
<?php
$errors = [];

$data = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'content' => ''
];

$success = '';
$uploadedImage = '';

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Nhận dữ liệu
    $data['name'] = trim($_POST['name'] ?? '');
    $data['email'] = trim($_POST['email'] ?? '');
    $data['subject'] = trim($_POST['subject'] ?? '');
    $data['content'] = trim($_POST['content'] ?? '');

    // 2. Kiểm tra dữ liệu
    if ($data['name'] === '') {
        $errors['name'] = 'Vui lòng nhập họ tên';
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Email không hợp lệ';
    }

    if ($data['content'] === '') {
        $errors['content'] = 'Vui lòng nhập nội dung';
    }

    // 3. Kiểm tra ảnh upload
    $hasImage = false;
    $imageExtension = '';

    if ($_FILES['avatar']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $errors['avatar'] = 'Lỗi tải ảnh lên';

        } elseif ($_FILES['avatar']['size'] > 2 * 1024 * 1024) {
            $errors['avatar'] = 'Ảnh không được vượt quá 2MB';

        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['avatar']['tmp_name']);
            finfo_close($finfo);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                $errors['avatar'] = 'Chỉ chấp nhận JPG, PNG hoặc WEBP';
            } else {
                $hasImage = true;
                $imageExtension = $allowedTypes[$mime];
            }
        }
    }

    // 4. Nếu không có lỗi thì xử lý
    if (empty($errors)) {

        if ($hasImage) {
            $newName = bin2hex(random_bytes(16)) . '.' . $imageExtension;

            $uploadDir = __DIR__ . '/uploads/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            if (move_uploaded_file(
                $_FILES['avatar']['tmp_name'],
                $uploadDir . $newName
            )) {
                $uploadedImage = $newName;
            } else {
                $errors['avatar'] = 'Không thể lưu ảnh';
            }
        }

        if (empty($errors)) {
            $success = 'Gửi liên hệ thành công!';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form liên hệ</title>
</head>
<body>

<h2>Form liên hệ</h2>

<?php if ($success !== ''): ?>
    <p style="color: green;">
        <?= e($success) ?>
    </p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Họ tên:</label><br>
    <input type="text" name="name"
           value="<?= e($data['name']) ?>">
    <p style="color:red;">
        <?= e($errors['name'] ?? '') ?>
    </p>

    <label>Email:</label><br>
    <input type="text" name="email"
           value="<?= e($data['email']) ?>">
    <p style="color:red;">
        <?= e($errors['email'] ?? '') ?>
    </p>

    <label>Chủ đề:</label><br>
    <input type="text" name="subject"
           value="<?= e($data['subject']) ?>">
    <br><br>

    <label>Nội dung:</label><br>
    <textarea name="content"><?= e($data['content']) ?></textarea>
    <p style="color:red;">
        <?= e($errors['content'] ?? '') ?>
    </p>

    <label>Ảnh đại diện:</label><br>
    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
    <p style="color:red;">
        <?= e($errors['avatar'] ?? '') ?>
    </p>

    <button type="submit">Gửi liên hệ</button>

</form>

<?php if ($uploadedImage !== ''): ?>
    <p>Ảnh đã tải lên:</p>
    <img src="uploads/<?= e($uploadedImage) ?>"
         width="150" alt="Ảnh đại diện">
<?php endif; ?>

</body>
</html>
