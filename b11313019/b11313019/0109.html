<?php
  error_reporting(0);
  $submitted = ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['from_shop']));
  $lv = $_POST['lv'] ?? null;
  $cc = $_POST['cc'] ?? null;
  $a  = $_POST['a'] ?? null;
  $sum = 0;
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <title>左側垂直功能鍵範例</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: "Microsoft JhengHei", sans-serif;
      display: flex;
      min-height: 100vh;
    }
    .sidebar {
      width: 180px;
      background-color: #2c3e50;
      display: flex;
      flex-direction: column;
      padding: 16px 10px;
      gap: 8px;
      flex-shrink: 0;
    }
    .sidebar button {
      padding: 12px;
      border: none;
      border-radius: 6px;
      background-color: #34495e;
      color: #ffffff;
      font-size: 15px;
      text-align: left;
      cursor: pointer;
    }
    .sidebar button.active,
    .sidebar button:hover {
      background-color: #1abc9c;
    }
    .content {
      flex: 1;
      padding: 24px;
    }
    .panel {
      display: none;
    }
    .panel.active {
      display: block;
    }
    .shop-box {
      background-color: pink;
      color: brown;
      padding: 20px;
      border-radius: 8px;
    }
    .result-box {
      margin-top: 16px;
      padding: 12px;
      background-color: rgba(255, 255, 255, 0.7);
      border-radius: 6px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <nav class="sidebar">
    <button type="button" class="<?= $submitted ? '' : 'active' ?>" onclick="showTab(0, this)">返回首頁</button>
    <button type="button" onclick="showTab(1, this)">會員中心</button>
    <button type="button" onclick="showTab(2, this)">最新通知</button>
    <button type="button" onclick="showTab(3, this)">恩的私人ai</button>
    <button type="button" onclick="showTab(4, this)">線上客服</button>
    <button type="button" class="<?= $submitted ? 'active' : '' ?>" onclick="showTab(5, this)">超市</button>
  </nav>

  <main class="content">
    <section class="panel <?= $submitted ? '' : 'active' ?>">
      <h2>返回首頁</h2>
      <p>這裡是首頁內容。</p>
    </section>

    <section class="panel">
      <h2>會員中心</h2>
      <p>這裡是會員中心內容。</p>
    </section>

    <section class="panel">
      <h2>最新通知</h2>
      <p>這裡是最新通知內容。</p>
    </section>

    <section class="panel">
      <h2>恩的私人ai</h2>
      <p>這裡是恩的私人ai內容。</p>
    </section>

    <section class="panel">
      <h2>線上客服</h2>
      <p>這裡是線上客服內容。</p>
    </section>

    <section class="panel <?= $submitted ? 'active' : '' ?>">
      <div class="shop-box">
        <marquee><h1>杰恩跳樓大拍賣會場</h1></marquee>

        <form action="" method="post">
          <input type="hidden" name="from_shop" value="1">
          <p>一、拍賣品<br>
          supra A90  (38000元) <input type="checkbox" name="lv" value="1">
          <img src="bag1.jpg" width="250" alt="supra A90">
          supra A80 (28000元) <input type="checkbox" name="cc" value="1">
          <img src="bag2.jpg" width="250" alt="supra A80">
          </p>

          <p>二、加購：黑色烤漆（1000元）<img src="bag3.jpg" width="150" alt="黑色烤漆"><br>
          <input type="radio" name="a" value="0"> <label>0</label>
          <input type="radio" name="a" value="1"> <label>1</label>
          <input type="radio" name="a" value="2"> <label>2</label>
          <input type="radio" name="a" value="3"> <label>3</label>
          <input type="radio" name="a" value="4"> <label>4</label>
          </p>

          <p><input type="submit" value="點我送出"></p>
        </form>

        <?php if ($submitted): ?>
          <div class="result-box">
            <?php
              if ($lv) { echo " 您買了一個藍色supra, 恭喜! 恭喜!"; $sum += 38000; }
              if ($cc) { echo " 您買了一個紅色supra, 恭喜!";       $sum += 28000; }
              if ($a)  { echo " 您買了 $a 吊飾, 恭喜 $a 點點!";   $sum += $a * 100; }
              if ($lv || $cc) echo "總價= $sum, 從您的帳戶扣除, 謝謝光臨";
              else echo "最少要買一台車喔";
            ?>
          </div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <script>
    function showTab(index, btn) {
      document.querySelectorAll('.panel').forEach((el, i) => {
        el.classList.toggle('active', i === index);
      });
      document.querySelectorAll('.sidebar button').forEach((el) => {
        el.classList.remove('active');
      });
      btn.classList.add('active');
    }
  </script>
</body>
</html>
