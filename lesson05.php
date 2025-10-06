<?php

for ($i = 0; $i < 4; $i++) {
    for ($j = 0; $j < $i; $j++) {
        echo "*";
    }

    for ($j = 1; $j <= 4 - $i; $j++) {
        echo $j;
    }

    for ($j = 3 - $i; $j >= 1; $j--) {
        echo $j;
    }

    echo PHP_EOL;
}