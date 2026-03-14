<?php

$n = 123;
$temp = $n;
$sum = 0;

while($temp > 1)
{
  // echo (int)$temp."----\n";
    (int)$rem = (int)$temp % (int)10;
    (int)$sum = (int)$sum+$rem;
    (int)$temp = (int)$temp/10;
    echo (int)$rem."\n";

}


echo "$sum\n";

?>