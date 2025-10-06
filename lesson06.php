<?php

for ($i = 0; $i < 5; $i++) {
    for ($j = 0; $j < 4 - $i; $j++) {
        echo "*";
    }

    for ($j = 5; $j >= 5 - $i; $j--) {
        echo $j;
    }

    for ($j = 5 - $i + 1; $j <= 5; $j++) {
        echo $j;
    }

    echo PHP_EOL;
}