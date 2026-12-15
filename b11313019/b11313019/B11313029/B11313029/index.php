<html>
<body bgcolor=pink text=brown>
<marquee><h1>杰恩跳樓大拍賣會場</h1></marquee>

<form action="" method="post">
  <p>一、拍賣品<br>
  supra A90  (38000元) <input type=checkbox name='lv' value=1>
  <img src=bag1.jpg width=250>
  supra A80 (28000元) <input type=checkbox name='cc' value=1>
  <img src=bag2.jpg width=250>
  <p>二、加購：黑色烤漆（1000元）<img src=bag3.jpg width=150><br>
  <input type=radio name="a" value="0"> <label>0</label>
  <input type=radio name="a" value="1"> <label>1</label>
  <input type=radio name="a" value="2"> <label>2</label>
  <input type=radio name="a" value="3"> <label>3</label>
  <input type=radio name="a" value="4"> <label>4</label>
  <p> <input type="submit" value="點我送出">
</form>

</body>
</html>

<?php
  error_reporting(0);
  $lv = $_POST['lv'];
  $cc = $_POST['cc'];
  $a  = $_POST['a'];
  $sum = 0;
  if($lv) {echo " 您買了一個藍色supra, 恭喜! 恭喜!";   $sum += 38000;}
  if($cc) {echo " 您買了一個紅色supra, 恭喜!";       $sum += 28000;}
  if($a)  {echo " 您買了 $a 吊飾, 恭喜 $a 點點!";   $sum += $a*100;}
  if($lv || $cc) echo "總價= $sum, 從您的帳戶扣除, 謝謝光臨";
  else echo "最少要買一台車喔";
?>
