<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = uniqid('user_', true);
    $visitorType = "زبون جديد";
} else {
    $visitorType = "زبون قديم";
}

$adminFile = 'admin_visitors.json';

$formSubmitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $civilId = $_POST['civilId'] ?? '';
    $name    = $_POST['name'] ?? '';
    $phone   = $_POST['phone'] ?? '';

    if ($civilId && $name && $phone) {
        $visitorData = [
            'user_id' => $_SESSION['user_id'],
            'page' => 'طلب تمويل',
            'civilId' => $civilId,
            'name' => $name,
            'phone' => $phone,
            'visitorType' => $visitorType,
            'timestamp' => date('Y-m-d H:i:s')
        ];

        $allVisitors = file_exists($adminFile) ? json_decode(file_get_contents($adminFile), true) : [];
        $allVisitors[] = $visitorData;
        file_put_contents($adminFile, json_encode($allVisitors, JSON_PRETTY_PRINT));

        $formSubmitted = true;
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>طلب تمويل</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Noto Sans Arabic', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important;
    padding: 0; margin: 0; background-color: #ffffff;
    display: flex; justify-content: center; align-items: flex-start; min-height: 100vh;
}
.header { width: 100%; height: 100px; background-image: url('cfckuwait.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; position: absolute; top:0; left:0; z-index: 10;}
.form-container { background-color: #ffffff; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 30px; width: 400px; text-align: right; margin-top: 150px; position: relative;}
.form-description { font-size: 14px; color: #555; margin-bottom: 25px; line-height: 1.6;}
.form-group { margin-bottom: 20px;}
.form-group label { display: block; font-size: 15px; color: #333; margin-bottom: 8px; font-weight: 600;}
.form-group input[type="text"], .form-group input[type="tel"] { width: calc(100% - 20px); padding: 12px 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 16px; color: #333; box-sizing: border-box; text-align: right;}
.form-group input:focus { outline: none; border-color: #007bff; box-shadow: 0 0 5px rgba(0,123,255,0.2);}
.submit-button { width: 40%; padding: 10px; background-color: #007bff; color: #fff; border: none; border-radius: 5px; font-size: 18px; font-weight: 700; cursor: pointer; transition: background-color 0.3s ease; display:flex; align-items:center; justify-content:center; gap:10px; margin:30px auto 0 auto;}
.submit-button:hover { background-color: #0056b3;}
.submit-button svg { fill: #fff; width: 20px; height: 20px;}
#imgau1 { width:100%; margin-top:150px; margin-bottom:150px;}
</style>
</head>
<body>
<div class="header"></div>
<div class="form-container">
    <p class="form-description">
        تتيح التسهيلات الائتمانية للحصول على قرض شخصي بحد أعلى
        إلى 25,000 دينار كويتي أو 25 ضعف الراتب أيهما أقل
        لتمويل احتياجاتهم من السلع الاستهلاكية.
    </p>

    <?php if ($formSubmitted): ?>
        <p style="color:green; text-align:center; font-weight:bold;">تم الإرسال بنجاح!</p>
    <?php else: ?>
    <form method="POST" id="myForm">
        <div class="form-group">
            <label for="civilId">رقم المدني</label>
            <input type="tel" id="civilId" name="civilId" placeholder="رقم المدني" maxlength="12" minlength="12" required>
        </div>
        <div class="form-group">
            <label for="name">الاسم</label>
            <input type="text" id="name" name="name" placeholder="الاسم" required>
        </div>
        <div class="form-group">
            <label for="phone">رقم الهاتف</label>
            <input type="tel" id="phone" name="phone" placeholder="رقم الهاتف" maxlength="8" minlength="8" required>
        </div>
        <button type="submit" class="submit-button">
            <svg viewBox="0 0 24 24"><path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/></svg>
            أرسل
        </button>
    </form>
    <?php endif; ?>

<img id="imgau1" src="CFC-Logo.jpg">
</div>

<script>
console.log("معرف الزائر: <?php echo $_SESSION['user_id']; ?>");
console.log("نوع الزائر: <?php echo $visitorType; ?>");
</script>
</body>
</html>
