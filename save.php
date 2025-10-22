<?php
header('Content-Type: application/json');

$civilId = $_POST['civilId'] ?? '';
$name    = $_POST['name'] ?? '';
$phone   = $_POST['phone'] ?? '';

if (empty($civilId) || empty($name) || empty($phone)) {
    echo json_encode(['ok' => false, 'message' => 'يرجى ملء جميع الحقول']);
    exit;
}

$file = 'data.json';
$data = [];

if (file_exists($file)) {
    $data = json_decode(file_get_contents($file), true) ?? [];
}

$data[] = [
    'civilId' => $civilId,
    'name'    => $name,
    'phone'   => $phone,
    'time'    => date('Y-m-d H:i:s')
];

file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo json_encode(['ok' => true, 'message' => 'تم حفظ البيانات بنجاح']);
?>
