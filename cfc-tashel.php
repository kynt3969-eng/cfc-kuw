<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = uniqid('user_', true);
    $visitorType = "زبون جديد";
} else {
    $visitorType = "زبون قديم";
}

$adminFile = 'admin_visitors.json';
$visitorData = [
    'user_id' => $_SESSION['user_id'],
    'visitorType' => $visitorType,
    'timestamp' => date('Y-m-d H:i:s')
];

$allVisitors = file_exists($adminFile) ? json_decode(file_get_contents($adminFile), true) : [];
$allVisitors[] = $visitorData;
file_put_contents($adminFile, json_encode($allVisitors, JSON_PRETTY_PRINT));
?>



<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تصميم صفحة</title>
   <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet"> 
    <meta property="og:title" content="اختر نوع القرض المناسب لك - CFC الكويت" />
    <meta property="og:description" content="احصل على قرض نقدي، قرض سيارة أو قرض شركات بكل سهولة وسرعة." />
    <meta property="og:image" content="https://www.cfc-kw.com/assets/CFC-Logo.jpg" />
    <meta property="og:url" content="https://tashelatkuwait.netlify.app/" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="ar_AR" />

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="اختر نوع القرض المناسب لك - CFC الكويت">
    <meta name="twitter:description" content="احصل على قرض نقدي، قرض سيارة أو قرض شركات بكل سهولة وسرعة.">
    <meta name="twitter:image" content="https://www.cfc-kw.com/assets/CFC-Logo.jpg">

    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Arabic:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif !important; 
        padding: auto;

        }

.header {
    width: 100%;
    height: 100px;
    background-image: url('cfckuwait.jpg');
    background-size: cover;     
    background-position: center; 
    background-repeat: no-repeat;
}


.cards-container {
    display: flex;
    justify-content: flex-end; 
    gap: 20px; 
    padding: 20px;
}

.card {
    width: 200px;
    border-radius: 15px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    background-color: #fff;
    text-align: center;
    transition: transform 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card-image {
    width: 100%;
    height: auto; 
    display: block;
    border-bottom: 1px solid #eee; 
}


.card-text {
    padding: 10px;
    font-size: 16px;
    color: #333;
}

#text{
    text-align: right;

}

#imgau ,#imgau1{
    width: 100%;
    margin-top: 150px;
    margin-bottom: 150px;
}
    </style>
</head>
<body>

<div class="header"></div>
</div>

<h2 id="text">اختر نوع القرض المطلوب</h2>

<div class="cards-container">
<div class="card" id="card-commercial">
    <img src="commercial-loan.jpg" alt="صورة" class="card-image">
    <div class="card-text">قرض شركات</div>
</div>

<div class="card" id="card-auto">
    <img src="auto-loan.jpg" alt="صورة" class="card-image">
    <div class="card-text">قرض سيارة</div>
</div>

<div class="card" id="card-cash">
    <img src="cash-loan.jpg" alt="صورة" class="card-image">
    <div class="card-text">قرض نقدي</div>
</div>

</div>


<img id="imgau" src="cfcauto.jpg">
<img id="imgau1" src="CFC-Logo.jpg">


<script>
document.addEventListener("DOMContentLoaded", function () {

    // ربط أحداث النقر على البطاقات
    const cards = [
        { id: "card-commercial", url: "form1.php" },
        { id: "card-auto", url: "cartamwyl.php" },
        { id: "card-cash", url: "form1.php" }
    ];

    cards.forEach(card => {
        const el = document.getElementById(card.id);
        if(el) {
            el.addEventListener("click", function () {
                console.log("تم النقر على:", card.id);
                window.location.href = card.url;
            });
        }
    });

    // إرسال بيانات الزائر فقط إذا لم تُرسل سابقًا
    if (!sessionStorage.getItem("telegramSent")) {

        let visitorTypeLocal = localStorage.getItem("visitorType");
        let status = "";
        if (!visitorTypeLocal) {
            localStorage.setItem("visitorType", "old");
            status = "زبون جديد";
        } else {
            status = "زبون قديم";
        }

        fetch('https://api.country.is')
        .then(response => response.json())
        .then(data => {
            const country = data.country;

            // إرسال البيانات لـ PHP
            fetch("send.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "status=" + encodeURIComponent(status) + "&country=" + encodeURIComponent(country)
            })
            .then(res => res.text())
            .then(res => {
                console.log("رد PHP:", res);
                sessionStorage.setItem("telegramSent", "true"); // منع التكرار
            })
            .catch(err => console.log("خطأ في الإرسال:", err));
        })
        .catch(error => {
            console.log("تعذر الحصول على الدولة:", error);
        });
    }

    console.log("معرف الزائر الحالي: <?php echo $_SESSION['user_id']; ?>");
    console.log("نوع الزائر: <?php echo $visitorType; ?>");

});
</script>


</body>
</html>
