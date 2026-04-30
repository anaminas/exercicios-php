<?php

echo "Digite um número: ";

$numero = (int) trim(fgets(STDIN));

echo "\n";

for ($i = 1; $i <= 10; $i++) {
    echo $numero * $i . "\n";
}

