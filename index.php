<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body style="background-color: #282727;">
    


<h1 style="text-align: center; color: #4ab2de;">งานที่ 1 ธมลวรรณ เย็นวัฒนา BIT.2/5 เลขที่ 39</h1>

<a href="while.php" style="color: rgb(130, 130, 231); font-size: 30px; text-align: center;">While Loop</a>

<div style="background-color: gray; width: 500px; height: 600px; text-align: center; margin: auto; border-radius: 20px;">




    <form action="">
        <label for="" style="color: #d6a2f5; font-size: 30px;">เลขแม่สูตรคูณ</label>  <br>
            <input type="number" name="num" id="" style="color: black; font-size: 20px; border-radius: 10px; padding: 5px 10px; margin-top: 10px;">

            <input type="submit" value="คำนวณ" style="color: white; background-color: #86d9fd; font-size: 20px; border-radius: 10px; padding: 5px 10px; margin-top: 10px;">
    </form>

    <text style="color: pink; font-size: 30px; text-align: center;">
        <?php
         if(isset($_GET["num"])){
            $num= $_GET["num"];

                echo "สูตรคูณแม่" . $num . "<br>" ;
                //. เริ่ม    จบ.  เพิ่มทีละ1
                for($i = 1; $i<=12; $i++){
                 echo $num . " x " . $i . " = " . ($num * $i) . "<br>";

             }
            }

        ?>
    </text>


</div>







</body>
</html>