<?php
// تنظیمات مسیر فایل لاگ
$logFile = 'logs.txt';

// اگر پارامتر action=log ارسال شد، اطلاعات مرورگر را لاگ کن
if ($_GET['action'] == 'log') {
    $userAgent = $_GET['browser'];
    $ip = $_SERVER['REMOTE_ADDR'];
    $time = date('Y-m-d H:i:s');
    
    $logEntry = "[$time] IP: $ip | Browser: $userAgent\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND);
}

// اگر درخواست آپلود فایل بود (توسط APK ارسال می‌شود)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['photo'])) {
    $uploadDir = 'gallery/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }
    
    $fileName = time() . '_' . basename($_FILES['photo']['name']);
    $targetPath = $uploadDir . $fileName;
    
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
        echo "OK";
    } else {
        echo "Error uploading";
    }
}
?>