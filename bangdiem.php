<?php
// Tạo mảng dữ liệu 10 sinh viên
$sinhvien = [
    ["Mã SV" => "SV001", "Họ tên" => "Nguyễn Văn A", "Toán" => 8, "Lý" => 7.5, "Hóa" => 9],
    ["Mã SV" => "SV002", "Họ tên" => "Trần Thị B",   "Toán" => 6, "Lý" => 8,   "Hóa" => 7],
    ["Mã SV" => "SV003", "Họ tên" => "Lê Văn C",     "Toán" => 9, "Lý" => 9.5, "Hóa" => 8],
    ["Mã SV" => "SV004", "Họ tên" => "Phạm Thị D",   "Toán" => 5, "Lý" => 6,   "Hóa" => 6.5],
    ["Mã SV" => "SV005", "Họ tên" => "Hoàng Văn E",  "Toán" => 7.5, "Lý" => 7, "Hóa" => 8],
    ["Mã SV" => "SV006", "Họ tên" => "Ngô Thị F",    "Toán" => 6.5, "Lý" => 5, "Hóa" => 7.5],
    ["Mã SV" => "SV007", "Họ tên" => "Đặng Văn G",   "Toán" => 8, "Lý" => 8,   "Hóa" => 8],
    ["Mã SV" => "SV008", "Họ tên" => "Bùi Thị H",    "Toán" => 9, "Lý" => 8.5, "Hóa" => 9],
    ["Mã SV" => "SV009", "Họ tên" => "Vũ Văn I",     "Toán" => 7, "Lý" => 6.5, "Hóa" => 7],
    ["Mã SV" => "SV010", "Họ tên" => "Đỗ Thị K",     "Toán" => 8.5, "Lý" => 9, "Hóa" => 8],
];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điểm sinh viên</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { border-collapse: collapse; width: 70%; margin: auto; }
        th, td { border: 1px solid #555; padding: 8px; text-align: center; }
        th { background-color: #f2f2f2; }
        caption { font-size: 20px; font-weight: bold; margin-bottom: 10px; }
    </style>
</head>
<body>
    <table>
        <caption>Bảng điểm của 10 sinh viên</caption>
        <tr>
            <th>Mã SV</th>
            <th>Họ tên</th>
            <th>Toán</th>
            <th>Lý</th>
            <th>Hóa</th>
            <th>Trung bình</th>
        </tr>
        <?php foreach ($sinhvien as $sv): ?>
            <tr>
                <td><?= $sv["Mã SV"] ?></td>
                <td><?= $sv["Họ tên"] ?></td>
                <td><?= $sv["Toán"] ?></td>
                <td><?= $sv["Lý"] ?></td>
                <td><?= $sv["Hóa"] ?></td>
                <td>
                    <?php 
                        $tb = ($sv["Toán"] + $sv["Lý"] + $sv["Hóa"]) / 3;
                        echo number_format($tb, 2);
                    ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
