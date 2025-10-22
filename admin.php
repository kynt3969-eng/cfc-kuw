<?php
$file = 'data.json';
$data = [];

if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true) ?? [];
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة الإدارة</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<h2>لوحة إدارة البيانات</h2>
<table>
    <thead>
        <tr>
            <th>الرقم المدني</th>
            <th>الاسم</th>
            <th>رقم الهاتف</th>
            <th>وقت الإدخال</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['civilId']) ?></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['phone']) ?></td>
            <td><?= $item['time'] ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if(empty($data)): ?>
        <tr><td colspan="4">لا توجد بيانات بعد</td></tr>
        <?php endif; ?>
    </tbody>
</table>
</div>
</body>
</html>
