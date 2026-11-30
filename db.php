<?php
// بيانات الاتصال بقاعدة البيانات في localhost
$host = "localhost";
$user = "root";
$password = "";
$db = "amine";

// إنشاء الاتصال
$conn = new mysqli($host, $user, $password, $db);

// التحقق من الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}

// ضبط الترميز لدعم العربية
$conn->set_charset("utf8mb4");

?>