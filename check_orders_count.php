<?php
// إيقاف أي أخطاء تحذيرية قد تظهر كنصوص وتخرب الرقم
error_reporting(0); 

include 'db.php';

if ($conn->connect_error) {
    die("0"); // إذا فشل الاتصال نرسل صفر
}

$res = $conn->query("SELECT COUNT(*) as total FROM orders");
$data = $res->fetch_assoc();

// استخدام trim للتأكد من إرسال الرقم فقط بدون فراغات أو أسطر
echo trim($data['total']);
exit(); // لضمان عدم طباعة أي شيء آخر بعد الرقم
?>