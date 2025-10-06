<?php
$row = 4;

for ($i = 1; $i <= $rows; $i++) {
    for ($j = 1; $j <= $rows - $i; $j++) {
        echo "*";
    }

    // 左側の数字（1からiまで）
    for ($j = 1; $j <= $i; $j++) {
        echo $j;
    }

    // 右側の数字（i-1から1まで逆順）
    for ($j = $i - 1; $j >= 1; $j--) {
        echo $j;
    }

    echo PHP_EOL;
}
