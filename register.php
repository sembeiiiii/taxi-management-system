<?php
    require_once 'db.php';
    
    if(isset($_POST['submit'])){
        $account= $_POST["account"];
        $pwd =$_POST["pwd"];

        $sql = "INSERT INTO driver(account, pwd) VALUES
        ('$account', '$pwd')";
        mysqli_query($con, $sql);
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
        <h1>Register</h1>
        <form name="user" method="post" action="register.php">
            <div class="text_f">
                <input type="text" name="account" size="10" required>
                <span></span>
                <label>帳號</label>
            </div>
            <div class="text_f">
                <input type="password" name="pwd"  size="10" required>
                <span></span>
                <label>密碼</label>
            </div>
            <input type="submit" name="submit" value="註冊">
            <div class="signup_link">
                有帳號了嗎? <a href="login.php">快登入!</a>
            </div> 

        </form>
        </div>
    </body>
</html>