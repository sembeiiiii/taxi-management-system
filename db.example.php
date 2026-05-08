<?php
// 複製這個檔案為 db.php，並填入您自己的 MySQL 連線資訊
// Copy this file to db.php and fill in your own MySQL credentials

$user = 'root';                  // 資料庫帳號
$pass = 'YOUR_PASSWORD_HERE';    // 資料庫密碼
$db   = 'taxi';                  // 資料庫名稱
$host = 'localhost';             // 主機（部署到雲端時改為對應 host）

$con = mysqli_connect($host, $user, $pass, $db);
$con->set_charset("utf8");
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>
