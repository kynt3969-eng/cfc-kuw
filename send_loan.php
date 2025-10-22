<?php
session_start();

if (isset($_POST['paymentDuration'], $_POST['loanType'], $_POST['requiredFunding1'], $_POST['requiredFunding2'], $_POST['purchaseLocation'])) {

    $paymentDuration   = $_POST['paymentDuration'];
    $loanType          = $_POST['loanType'];
    $requiredFunding1  = $_POST['requiredFunding1'];
    $requiredFunding2  = $_POST['requiredFunding2'];
    $purchaseLocation  = $_POST['purchaseLocation'];

    $userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : 'زائر غير معرف';
    $userId   = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'غير معرف';

    $telegramBotToken = '8425197248:AAGClaYhc-j_qkn1tVP1XGLozQ2Hc3SeqrI';
    $telegramChatID   = '8201670834';

    $message = "📩 تم إرسال طلب تمويل سيارة من الزائر:\n";
    $message .= "الاسم: $userName\n";
    $message .= "المعرف: $userId\n";
    $message .= "مدة السداد: $paymentDuration شهور\n";
    $message .= "نوع القرض: $loanType\n";
    $message .= "الدفعة المقدمة: $requiredFunding1 دينار\n";
    $message .= "مبلغ التمويل المطلوب: $requiredFunding2 دينار\n";
    $message .= "مكان الشراء: $purchaseLocation\n";
    $message .= "التوقيت: " . date('Y-m-d H:i:s') . "\n";

    $telegramApiUrl = "https://api.telegram.org/bot$telegramBotToken/sendMessage?chat_id=$telegramChatID&text=" . urlencode($message);

    $response = file_get_contents($telegramApiUrl);
    if ($response !== false) {
        echo "تم الإرسال بنجاح";
    } else {
        echo "حدث خطأ أثناء الإرسال";
    }

} else {
    echo "البيانات غير مكتملة";
}
