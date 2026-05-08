<?php

require_once 'db.php';

if(isset($_POST['submit'])){
    $account = trim($_POST["account"]);
    $pwd = trim($_POST["pwd"]);

    $stmt = $con->prepare("SELECT * FROM driver WHERE account = ?");
    $stmt->bind_param("s", $account);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if ($pwd === $row['pwd']) {
            header('Location: receive.php');
            exit();
        } else {
            echo "帳號密碼錯誤";
            echo $pwd;
            echo $row['pwd'];
        }
    } else {
        echo "未註冊";
    }
}
?>



<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" >
        <title>DRIVER 甜田</title>
        <link rel="stylesheet" href="../fp/css/style2.css" type="text/css">
        <style>
            body{
                font-family: 'Noto Serif TC', serif;
                height: 100vh;
                background:linear-gradient(90deg, #ec9485,#ebe16f,#d18a4c);
            }
        </style>
    </head>
    <body>
        <div class="center">
        <h1>Login</h1>
        <form name="user" method="post" action="login.php">
            <div class="text_f">
                <input type="text" name="account" size="10" required>
                <span></span>
                <label>帳號 </label>
            </div>
            <div class="text_f">
                <input type="password" name="pwd" size="10" required>
                <span></span>
                <label>密碼 </label>
            </div>
            <input type="submit" name="submit" value="登入">
            <div class="signup_link">
                沒有帳號嗎? <a href="register.php">註冊</a>
            </div>
        </form>
        </div>
    </body>
</html>