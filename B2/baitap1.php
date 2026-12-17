<?php
$hocsinh = [
    ["name" => "Nguyen Van A", "class" => "CNTTD2025A", "A11" => 8.5, "A12" => 7.0, "A2" => 9.0],
    ["name" => "Tran Thi B", "class" => "CNTTD2025A", "A11" => 4.5, "A12" => 5.0, "A2" => 3.5],
    ["name" => "Le Van C", "class" => "CNTTD2025A", "A11" => 7.0, "A12" => 6.5, "A2" => 6.0],
    ["name" => "Pham Thi D", "class" => "CNTTD2025A", "A11" => 7.0, "A12" => 6.0, "A2" => 4.5],
    ["name" => "Hoang Van E", "class" => "CNTTD2025A", "A11" => 9.0, "A12" => 7.5, "A2" => 7.0]
];

function tinhdiemFinal($a11, $a12, $a2) {
    $diem = ($a11 * 0.3) + ($a12 * 0.3) + ($a2 * 0.4);
    return round($diem, 2);
}

function xepLoai($diem) {
    if ($diem >= 8) {
        return "Gioi";
    } elseif ($diem >= 6.5) {
        return "Kha";
    } elseif ($diem >= 5) {
        return "Trung binh";
    } else {
        return "Yeu";
    }
}

$errors = [];
$result = null;

// nhập dữ liệu từ form
if (isset($_POST["submit"])) {
    $name = $_POST["name"];
    $class = $_POST["class"];
    $a11 = $_POST["A11"];
    $a12 = $_POST["A12"];
    $a2 = $_POST["A2"];

    // validate du lieu
    if ($name == "") {
        $errors[] = "Ho ten khong duoc de trong";
    }

    if ($class == "") {
        $errors[] = "Lop khong duoc de trong";
    }

    if (!is_numeric($a11) || $a11 < 0 || $a11 > 10) {
        $errors[] = "Diem A11 phai tu 0 den 10";
    }

    if (!is_numeric($a12) || $a12 < 0 || $a12 > 10) {
        $errors[] = "Diem A12 phai tu 0 den 10";
    }

    if (!is_numeric($a2) || $a2 < 0 || $a2 > 10) {
        $errors[] = "Diem A2 phai tu 0 den 10";
    }

    // nếu dữ liệu ok
    if (empty($errors)) {
        $diemTB = tinhdiemFinal($a11, $a12, $a2);
        $loai = xepLoai($diemTB);

        $result = [
            "name" => $name,
            "diemTB" => $diemTB,
            "loai" => $loai
        ];
    }
}
?>

<!DOCTYPE html>

<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quan ly diem sinh vien</title>
</head>
<body>

<h2>Danh sách sinh viên</h2>

<?php
echo "<table border='1' cellpadding='8' cellspacing='0'>";
echo "<tr>
        <th>STT</th>
        <th>Ho ten</th>
        <th>Lop</th>
        <th>A11</th>
        <th>A12</th>
        <th>A2</th>
        <th>Diem tong ket</th>
        <th>Xep loai</th>
      </tr>";

$stt = 1;

foreach ($hocsinh as $hs) {
    $diemTB = tinhdiemFinal($hs["A11"], $hs["A12"], $hs["A2"]);
    $loai = xepLoai($diemTB);

    echo "<tr>";
    echo "<td>$stt</td>";
    echo "<td>" . htmlspecialchars($hs["name"]) . "</td>";
    echo "<td>" . htmlspecialchars($hs["class"]) . "</td>";
    echo "<td>" . $hs["A11"] . "</td>";
    echo "<td>" . $hs["A12"] . "</td>";
    echo "<td>" . $hs["A2"] . "</td>";
    echo "<td>$diemTB</td>";
    echo "<td>$loai</td>";
    echo "</tr>";

    $stt++;
}

echo "</table>";
?>

<hr>
<h2>Nhập thông tin sinh viên để tính điểm trung bình và xếp loại
</h2>

<form method="POST" action="">

Ho ten:
<input type="text" name="name">
<br><br>

Lop:
<input type="text" name="class">
<br><br>

Diem A11:
<input type="number" name="A11" min="0" max="10" step="any">
<br><br>

Diem A12:
<input type="number" name="A12" min="0" max="10" step="any">
<br><br>

Diem A2:
<input type="number" name="A2" min="0" max="10" step="any">
<br><br>

<button type="submit" name="submit">Tinh diem</button>

</form>

<?php
// hiển thị lỗi nếu có
if (!empty($errors)) {
    echo "<h3>Du lieu khong hop le:</h3>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
}

// hiên thị kết quả nếu có
if ($result != null) {
    echo "<h3>KET QUA:</h3>";
    echo "Ho ten: " . htmlspecialchars($result["name"]) . "<br>";
    echo "Diem tong ket: " . $result["diemTB"] . "<br>";
    echo "Xep loai: " . $result["loai"];
}
?>

</body>
</html>