<?php
    require_once 'db.php';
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
        .date input[type="date"] {
            width: 15%;
            height: 50px;
            font-size: 20px;
            border: 2px solid #19376D;
            color: #19376D;
            border-radius: 25px;
            background-color: white;
            text-align: center;
        }
        .date button{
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
        .date button:hover{
            border: 2px solid #A5D7E8 ;
            color: #19376D;
            background-color: #A5D7E8;
        }
        .pp{
            font-size: 25px;
        }
        .movee{
            margin-left: -60px;   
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
    <h1>日程查詢</h1>
        <form name="searching" method="post" action="today.php">
        <div class="date">
        <input type="date" name="search_date" min="2023-01-01" max="2023-12-31" required>
        <button type="submit">查詢</button>
        </div>    
        <br>
        <div class="search_context">
        <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">
        <?php
            if (isset($_POST['search_date'])) {
            $searchDate = $_POST['search_date'];

            $sql = "SELECT * FROM reverse WHERE day = ?  AND ((drive_reply IN ('同意訂單', '另外排車', '延後10-15分鐘')) AND user_reply = '同意')  ORDER BY day, time";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("s", $searchDate);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $time = $row["time"];
                    $formattedTime = date("H:i", strtotime($time)); 
                    echo "<div class='movee'>";
                    echo '<div class="container">';
                    echo '<div class="dataform">';
                    echo "<p>客戶姓名:" . $row["name"] ."<p>";
                    echo "<p>預約日期:" . $row["day"] ."<p>";      
                    echo "<p>預約時間:" . $formattedTime ."<p>";          
                    echo "<p>預約起點:" . $row["start"] ."<p>";
                    echo "<p>預約終點:" . $row["end"] ."<p>";
                    echo "<p>乘客數量:" . $row["number"] ."<p>";
                    echo "<p>聯絡方式:" . $row["phone"] ."<p>";
                    echo "<p>備註:" . $row["memo"] ."<p>";
                    echo "<p>司機回覆:" . $row["drive_reply"] ."<p>";  
                    echo "<p>客人回覆:" . $row["user_reply"] ."<p>";     
                    echo "</div>"; 
                    echo "</div>"; 
                    echo "</div>"; 
                }
                echo "</div>";        
            } else {
                echo "<p class='pp'>今日無客戶預約</p>";
            }
            
        }
        
    ?>
        </div>

    </form>
    </div>


    </body>
</html>