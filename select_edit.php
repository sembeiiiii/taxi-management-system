<?php
    require_once 'db.php';
    if (isset($_POST['submit']))
    {
        $form_id = $_POST['form_id'];
        $query = "SELECT form_id FROM `reverse` WHERE form_id = ?";
        $statement = $con->prepare($query);
        $statement->bind_param('d', $form_id);
        $statement->execute();
        $statement->store_result();

        $pageExists = $statement->num_rows == 1;
        if ($pageExists)
        {
            header("Location: edit.php?id=$form_id");
            exit();
        }
        else
        {
            echo "無法找到編輯的頁面...";
        }
    }
?>



<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>計程車管理系統</title>
        <link rel="stylesheet" href="css/style4.css" type="text/css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap" rel="stylesheet">
        <style>
            h1{
            margin-top: 20px;
            margin-bottom: 20px;
            color: #19376D;
            }

            .search select{
                width: 15%;
                height: 50px;
                font-size: 20px;
                border: 2px solid #19376D;
                color: #19376D;
                border-radius: 25px;
                background-color: white;
                text-align: center;
            }
            .search input[type="submit"]{
                margin-left: 25px;
                width: 75px;
                height: 40px;
                border: 1px solid #19376D;
                border-radius: 15px ;
                font-size: 20px;
                cursor: pointer;
                background-color: #19376D;
                color: #FCFFE7;
            }
            .search input[type="submit"]:hover{
            border: 2px solid #A5D7E8 ;
            color: #19376D;
            background-color: #A5D7E8;
        }
        </style>
    </head>
    <body>
    <div class="block">
        <nav>
            <div class="content">
                <div class="logo"><a href="#">DriverTian</a></div>
                <ul class="link">
                    <li><a href="today.php">日程表</a></li>
                    <li><a href="receive.php">訂單回覆</a></li>
                    <li><a href="searching.php">訂單查詢</a></li>
                    <li><a href="select_edit.php">編輯訂單</a></li>
                    <li><a href="delete.php">訂單刪除</a></li>
                </ul>
            </div>
        </nav>
    </div>

    <div id="main">
            <h1>編輯訂單</h1>
            <form name="edit" method="post" action="edit.php">
                <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">
                <div class="search">
                <select id="id" name="form_id"  >
                    <option value="0">選擇訂單</option>

                    <?php
                    $statement = $con->prepare("SELECT form_id, name, day FROM `reverse`");
                    $statement->execute();

                    if ($statement->error) {
                        die("資料庫查詢錯誤: " . $statement->error);
                    }

                    $statement->bind_result($form_id, $name, $day);
                    while ($statement->fetch()) {
                        echo "<option value=\"$form_id\">$day $name</option>\n";
                    }
                    ?>
                </select>
                <input type="submit" name="submit" value="編輯" class="search" >
                </div>
            </form>
        </div>
    </body>
</html>

    </body>
</html>