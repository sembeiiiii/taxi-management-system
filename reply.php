<?php
    require_once 'db.php';

    if(isset($_POST['submit'])){
        $user_reply = $_POST["user_reply"];
        $form_id = $_POST["form_id"];


        $sql = "UPDATE reverse SET user_reply = ? WHERE form_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("si", $user_reply,$form_id);
        $stmt->execute();
        header('Location: complete.php');
        exit();
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>等待回覆</title>
        <link rel="stylesheet" href="css/style3.css" type="text/css">
        <style>
            body{
                font-family: 'Noto Serif TC', serif;
                height: 100vh;
                background:linear-gradient(90deg, #7F7FD5,#86A8E7,#91EAE4);
            }
            p{
                font-size: 18px;
                color: #7F7FD5;
                font-weight: bold;
                font-family: 'Noto Serif TC', serif;
            }
            .pp p{
                font-size: 18px;
                color: #7F7FD5;
                font-weight: bold;
                font-family: 'Noto Serif TC', serif;
            }
            .pp label {
            display: inline-block;
            margin-right: 10px;
            font-size: 18px;
            color: #7F7FD5;
            font-weight: bold;
            font-family: 'Noto Serif TC', serif;
            }
            .pp label:hover {
            display: inline-block;
            margin-right: 10px;
            font-size: 18px;
            color: #FFB4B4;
            font-weight: bold;
            font-family: 'Noto Serif TC', serif;
            }
        </style>
    </head>
    <body>
        <diV class="table">
            <h1>回覆</h1>
            <form name="reply" method="post" action="reply.php">               
                
                <?php
                require_once 'db.php';
                if(isset($_GET['form_id'])){
                    $form_id = $_GET['form_id'];
                    // 根據表單ID構建查詢語句
                    $sql = "SELECT * FROM reverse WHERE form_id = ?";
                    $stmt = $con->prepare($sql);
                    $stmt->bind_param("i", $form_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $row = $result->fetch_assoc();
                    if ($row) {
                        if (!empty($row['drive_reply'])) {
                            echo "<p>司機回覆: " . $row['drive_reply'] . "</p>";
                        } else {
                            echo "<p>司機回覆: 尚未回覆</p>";
                        }
                    } else {
                        echo "無法獲取表單 ID。";
                    }
                    echo "<input type='hidden' name='form_id' value='$form_id'>";

                }
                ?>
                <div class="pp">
                <p>客人回覆:</p>
                <label><input type="radio" name="user_reply" value="同意">同意</label>
                <label><input type="radio" name="user_reply" value="不同意">不同意</label>
                </div>
                <br>

                <div class="move">
                <input type="submit" name="submit" value="送出">
                <input type="reset" value="取消">
                </div>
            </form>
        </diV>
    </body>
</html>