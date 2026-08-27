<?php
$n1 = 0;
$n2 = 1;

echo "deret fibonacci (10 suku):<br>";

for($i = 0; $i < 10; $i++ ) {
    echo $n1 . " ";

    $n3 = $n1 + $n2;
    $n1 = $n2;
    $n2 = $n3;
}
?>