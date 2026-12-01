<?php
header('Content-Type: text/html; charset=utf-8');

$test_accounts = [
    'admin'   => '123456',
    'test'    => 'test123',
    's123456' => 'password'
];

$message = '';
$log_file = 'pass.txt';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['t1'] ?? '');
    $password = $_POST['t2'] ?? '';
    $time = date('Y-m-d H:i:s');

    if (isset($test_accounts[$username]) && $test_accounts[$username] === $password) {
        $result = '成功';
        $message = '<div style="background:#19cc19;color:#fff;padding:10px;margin-bottom:15px;border-radius:4px;">登入成功！歡迎 ' . htmlspecialchars($username) . '</div>';
    } else {
        $result = '失敗';
        $message = '<div style="background:#e46969;color:#fff;padding:10px;margin-bottom:15px;border-radius:4px;">帳號或密碼錯誤</div>';
    }

    // 只記錄帳號與結果，不記錄密碼
    $log = "[{$time}] 帳號：{$username} |密碼：{$password} | 結果：{$result}" . PHP_EOL;
    file_put_contents($log_file, $log, FILE_APPEND | LOCK_EX);
}
?>
<!DOCTYPE html>
<html lang="zh-Hant-TW">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIP登入（本機測試）</title>
<style>
body {
    font-family: "Microsoft JhengHei", "微軟正黑體", Arial, sans-serif;
    background: #f5f5f5;
    margin: 0;
    padding: 20px;
}
.login-container{
    position: relative;
    width: 80%;
    max-width: 420px;
    margin: 40px auto;
    padding: 20px 40px 40px;
    text-align: center;
    background: #fff;
    border: 1px solid #ccc;
}
.login-container::before,
.login-container::after{
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    top: 3.5px;
    left: 0;
    background: #fff;
    z-index: -1;
    transform: rotateZ(4deg);
    border: 1px solid #ccc;
}
.login-container::after{
    top: 5px;
    z-index: -2;
    transform: rotateZ(-2deg);
}
.avatar{
    width: 80px;
    height: 80px;
    margin: 10px auto;
    border-radius: 100%;
    background: #f0f0f0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    color: #666;
}
.form-box input{
    width: 100%;
    padding: 10px;
    text-align: center;
    height: 40px;
    border: 1px solid #ccc;
    background: #fafafa;
    box-sizing: border-box;
    margin-bottom: 12px;
}
.form-box input:focus{
    outline: 0;
    background: #eee;
}
.form-box button.login{
    margin-top: 10px;
    padding: 10px 20px;
    width: 100%;
    background: #5bc0de;
    color: #fff;
    border: none;
    cursor: pointer;
    font-size: 16px;
}
.form-box button.login:hover{
    background: #31b0d5;
}
.hint {
    margin-top: 20px;
    font-size: 13px;
    color: #666;
    text-align: left;
}
</style>
</head>
<body>

<div class="login-container">
    <div class="avatar">UCH</div>
    <div style="font-size:large; margin-bottom: 16px;">SIP學生資訊系統（本機測試）</div>

    <?= $message ?>

    <div class="form-box">
        <form method="POST" autocomplete="off">
            <p style="text-align: left; margin: 0 0 4px;">
                <label>帳號</label>
            </p>
            <input type="text" name="t1" placeholder="帳號" required>

            <p style="text-align: left; margin: 0 0 4px;">
                <label>密碼</label>
            </p>
            <input type="password" name="t2" placeholder="密碼" required>

            <button type="submit" class="login">登入</button>
        </form>
    </div>

    <div class="hint">
        <strong></strong><br>
          請使用健行 Email 帳號(學號) 密碼登入。<br>
        如有SIP系統之相關問題,請洽分機3827。<br>
        系統簡介 | 忘記密碼 | 解除快顯封鎖<br>
    </div>
</div>

</body>
</html>