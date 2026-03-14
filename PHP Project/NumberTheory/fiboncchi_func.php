<?php

function fibonacchi($fibo){

    $a[0] = 0;
    $a[1]= 1;
    for($i = 2; $i < $fibo; $i++){

        $a[$i] = $a[$i-1] + $a[$i-2];
        echo  $a[$i]."\n";
    }
       

}

fscanf(STDIN,"%d",$n);

 fibonacchi($n);
  
 echo "\n";
fscanf(STDIN,"%d",$s);
fibonacchi($s);


?>