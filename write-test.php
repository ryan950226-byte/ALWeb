
<?php
$folder = 'C:/xampp/uch-logs/';

if (!is_dir($folder)) {
    mkdir($folder, 0775, true);
}

$file = $folder . 'pass.txt';

$result = file_put_contents(
    $file,
    date('Y-m-d H:i:s') . " | PHP寫入測試成功\n",
    FILE_APPEND | LOCK_EX
);

if ($result !== false) {
    echo "成功！pass.txt 已建立。";
} else {
    echo "失敗！請檢查資料夾權限。";
}
?>
