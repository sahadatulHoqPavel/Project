<?php

// series (1*2+2.3+3.4......*n)

fscanf(STDIN,"%d",$n);

$multi = 1;
for($i=2;$i<=$n;$i++){

    $temp = $multi*$i;
    $multi = $i; 

}

?>