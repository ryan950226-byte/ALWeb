
<?php
$username = $_POST['username'] ?? '';

// 實際登入驗證結果應由後端驗證程序提供
$result = '測試登入';

$log = date('Y-m-d H:i:s')
     . " | 帳號：" . $username
     . " | 結果：" . $result
     . PHP_EOL;

// 寫入 htdocs 以外的紀錄檔
file_put_contents(
    'C:/xampp/private/pass.txt',
    $log,
    FILE_APPEND | LOCK_EX
);

echo "紀錄完成";
?>
