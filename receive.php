<?php
    require_once 'db.php';
?>

<?php
// 設定每頁顯示的資料數量
$perPage = 4;

// 取得總訂單數量
$totalOrders = $con->query("SELECT COUNT(*) as total FROM reverse")->fetch_assoc()['total'];

// 計算總頁數 取整數
$totalPages = ceil($totalOrders / $perPage);

// 取得當前頁數
$currentpage = isset($_GET['page']) ? $_GET['page'] : 1;

// 計算資料的偏移量
$offset = ($currentpage - 1) * $perPage;


    if(isset($_POST['response'])) {
        $response = $_POST['response'];
        $id = $_POST['id'];
        $sql = "UPDATE reverse SET drive_reply = ? WHERE form_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("si", $response, $id);
        $stmt->execute();

            
        header('Location: receive.php');
        exit();

        }
        if(isset($_POST['delay'])) {
            $id = $_POST['id'];
            $response = $_POST['delay'];            
            $sql = "UPDATE reverse SET drive_reply = ?, time = ADDTIME(time, '00:10:00') WHERE form_id = ?";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("si", $response, $id);
            $stmt->execute();
        
            header('Location: receive.php');
            exit();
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
    .pagination {
        text-align: center;
    }

    .pagination a {
        display: inline-block;
        padding: 8px 16px;
        text-decoration: none;
        color: #19376D;
        background-color: #A5D7E8;
        border-radius: 4px;
    }

    .pagination a.active {
        background-color: #19376D;
        color: #FCFFE7;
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
    <?php 
        echo "<br>";
        $sql = "SELECT * FROM reverse ORDER BY day, time LIMIT $perPage OFFSET $offset";
        $result = $con->query($sql); 
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $time = $row["time"];
                $formattedTime = date("H:i", strtotime($time)); 
                echo '<div class="container" id="' . $row["form_id"] . '">';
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
                echo'<form  method="post" action="receive.php">';                
                    echo '<input type="hidden" name="id" value="' . $row["form_id"] . '">';
                        echo'<div class="reply">';
                        echo '<button type="submit" id="accept" name="response" value="同意訂單" >同意訂單</button>';
                            echo '<span></span>';
                            echo '<button type="submit"  name="response" value="否決訂單" >否決訂單</button>';
                            echo '<span></span>';
                            echo '<button type="submit"  name="delay" value="延後10-15分鐘" >延後10-15分鐘</button>';
                            echo '<span></span>';
                            echo '<button type="submit"  name="response" value="另外排車" >幫您安排車，好嗎?</button>';
                    echo '</div>';
                    echo '</form>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "沒有預約資料";
        }
        ?>
    </div>
    <div class="pagination">
    <?php for ($page = 1; $page <= $totalPages; $page++): ?>
        <a href="receive.php?page=<?php echo $page; ?>" <?php if ($page == $currentpage) echo 'class="active"'; ?>><?php echo $page; ?></a>
    <?php endfor; ?>
    </div>

    </body>
</html>