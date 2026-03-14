<?php

// Fibonacchi Series with Array

 $n=4;
 $a=range(0,$n);
// $r = [5,6,8,9,7];
$f1 = 0;
$f2 = 1;
    
    $fibo=0;
  for($i=1;$i<=$n;$i++){
      
      $fibo  = $a[$f1]+$a[$f2];
      $a[$f1] = $a[$f2];
      $a[$f2]= $fibo;

  }
  	
	echo $fibo;
?>
