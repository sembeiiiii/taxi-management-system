<?php
    require_once 'db.php';
    $con->set_charset("utf8mb4");

    $form_id = null;
    $name = null;
    $day = null;
    $time = null;
    $start = null;
    $end	= null;
    $number = null;  
    $phone	= null;
    $memo = null;

    // 獲取訂單的資料
    if (isset($_POST['form_id'])) {
        $form_id = $_POST['form_id'];
    }
    // 查詢資料庫以獲取訂單的內容
    $sql = "SELECT * FROM reverse WHERE form_id = '$form_id'";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        // 顯示訂單的內容
        while ($row = $result->fetch_assoc()) {
            $time = $row["time"];
            $formattedTime = date("H:i", strtotime($time)); 
            $name = $row['name'];
            $day = $row['day'];
            $time = $formattedTime ;
            $start = $row['start'];
            $end = $row['end'];
            $number = $row['number'];
            $phone = $row['phone'];
            $memo = $row['memo'];
        }
    } 

        if (isset($_POST['sub'])) {
            $form_id = $_POST['form_id'];
            $name = isset($_POST['name']) ? $_POST['name'] : null;
            $day = isset($_POST['day']) ? $_POST['day'] : null;
            $time = isset($_POST['time']) ? $_POST['time'] : null;
            $start = isset($_POST['start']) ? $_POST['start'] : null;
            $end = isset($_POST['end']) ? $_POST['end'] : null;
            $number = isset($_POST['number']) ? $_POST['number'] : null;
            $phone = isset($_POST['phone']) ? $_POST['phone'] : null;
            $memo = isset($_POST['memo']) ? $_POST['memo'] : null;
            $stmt = $con->prepare("UPDATE reverse SET name=?, day=?, time=?, start=?, end=?, number=?, phone=?, memo=? WHERE form_id=?");
            
            $stmt->bind_param("ssssssssi", $name, $day, $time, $start, $end, $number, $phone, $memo, $form_id);
    

            $stmt->execute();
    

            $stmt->close();
            $con->close();
        }
    
    //print_r($_POST);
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
            h2{
            margin-top: 20px;
            margin-bottom: 20px;
            color: #19376D;
            }
            #main form{
                font-size: 18px;
                color: #19376D;
                font-weight: 500;
            }
            .table_input input{
                width: 10%;
                border-radius: 25px;
                height: 25px;
                margin-left: 15px;
                font-size: 16px;
                text-align: center;
                color: #19376D;
                border: 1px solid #19376D;
                background-color: white;
            }
            .shortselect{
                height: 28px;
                width: 100px;
                border-radius: 25px;
                border-color: #19376D;
            }   

            .memo{
                border-radius: 15px;
                border-color: #19376D;
            }
            input[type="submit"]{
                width: 95px;
                height: 40px;
                border: 1px solid;
                border-radius: 15px;
                font-size: 18px;
                cursor: pointer;
                margin-right: 10px;
                border-color: #19376D;
                background-color: #19376D;
                color: #FCFFE7;
                font-weight: bold;
            }

            input[type="submit"]:hover{
                border: 2px solid #A5D7E8 ;
                color: #19376D;
                background-color: #A5D7E8;
                transition: 0.5s;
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
                    <li><a href="receive.php">全部訂單</a></li>
                    <li><a href="searching.php">訂單查詢</a></li>
                    <li><a href="select_edit.php">編輯訂單</a></li>
                    <li><a href="delete.php">訂單刪除</a></li>
                </ul>
            </div>
        </nav>
    </div>

    <div id="main">
            <h2>編輯訂單</h2>

            <form name="edit" method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">
                <div class="table_input">
                姓名 <input type="text" name="name" value="<?php echo $name; ?>" required >
                <br>
                <br>
                日期 <input type="date" name="day" value="<?php echo $day; ?>" min="2023-01-01" max="2023-12-31" >
                <br>
                <br>
                時間 <input type="time" name="time" value="<?php echo $time; ?>">
                <br>
                <br>
                起點 <input type="text" name="start" value="<?php echo $start; ?>" >
                <br>
                <br>
                終點 <input type="text" name="end" value="<?php echo $end; ?>"  >       
                <br>
                <br>
                <div class="phone">
                    人數 
                    <select name="number" class="shortselect" value="<?php echo $number; ?>" > 
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                    </select> 
                    電話 <input type="text" name="phone"  value="<?php echo $phone; ?>" >  
                </div>
                <br>
                <label>備註</label><br>
                <textarea name="memo" class="memo" rows="5" cols="70" ><?php echo $memo; ?>
                </textarea>
                </div>
                <br>

                <input type="submit" name="sub" value="更新" >
            </form>
        </div>


    </body>
</html>