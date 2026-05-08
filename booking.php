<?php
    require_once 'db.php';
    if(isset($_POST['submit'])){
        $name= $_POST["name"];
        $day =$_POST["day"];
        $time=$_POST["time"];
        $start=$_POST["start"];
        $end=$_POST["end"];
        $number=$_POST["number"];
        $phone=$_POST["phone"];
        $memo=$_POST["memo"];
        $sql = "INSERT INTO reverse( name, day, time, start, end, number, phone, memo) VALUES
        ( '$name', '$day', '$time', '$start', '$end', '$number', '$phone', '$memo')";
        mysqli_query($con, $sql);
        
        $form_id = mysqli_insert_id($con);
        header('Location:reply.php?form_id=' . $form_id); // 將表單ID作為查詢參數傳遞到reply.php



        exit();
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>使用者預約表單</title>
        <link rel="stylesheet" href="css/style3.css" type="text/css">
        <style>
            body{
                font-family: 'Noto Serif TC', serif;
                height: 100vh;
                background:linear-gradient(90deg, #7F7FD5,#86A8E7,#91EAE4);
            }
        </style>
    </head>
    <body>
        <diV class="table">
            <h1>客戶預約單</h1>
            <form name="booking" method="post" action="booking.php">
            <input type="hidden" name="form_id" value="<?php echo $form_id; ?>">

                <div class="table_input">
                姓名 <input type="text" name="name" required >
                <br>
                <br>
                日期 <input type="date" name="day" min="2023-01-01" max="2023-12-31"required >
                <br>
                <br>
                時間 <input type="time" name="time"required>
                <br>
                <br>
                起點 <input type="text" name="start" required>
                <br>
                <br>
                終點 <input type="text" name="end" required>       
                <br>
                <br>
                <div class="phone">
                    人數 
                    <select name="number" class="shortselect"required > 
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                    </select> 
                    電話 <input type="text" name="phone"required>  
                </div>
                <br>
                <label>備註</label><br>
                <textarea name="memo" class="memo" rows="5" cols="70">
                </textarea>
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