<?php

/**
 * Important Pattern
 * 1
 * 2 3
 * 4 5 6
 * 7 8 9 10
 */

fscanf(STDIN,"%d",$n);

$count=0;
  for($row=1;$row<=$n;$row++){
   
    for($col=1;$col<=$row;$col++){
          
          $count+=1;
     
          echo $count." ";
    }

    echo"  \n";
}

?>