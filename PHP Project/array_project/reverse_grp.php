<?php
    fscanf(STDIN,"%d %d",$n,$k);
    
    for($i= 0; $i < $n; $i++){
        fscanf(STDIN,"%d\n",$a[$i]);
    }
      for($i = 0; $i < $n; $i+=$k){
          $left = $i;
          $right = $i + ($k - 1);
          while($left < $right){
             
                  if($n <= $right){
                      $right--;  
                  }
                $temp = $a[$right];
                $a[$right] = $a[$left];
                $a[$left] = $temp;
                $right--;
                $left++;
          }
      }
      for($i = 0; $i < $n; $i++){
          echo $a[$i].",";
      }

?>