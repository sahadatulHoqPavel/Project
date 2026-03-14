<?php

  $a = [2,4,5,6,7,8,9,10];
  $left = 0;
  $right = count($a)-1; 
  $target = 8;
  $found = -1;
  $c=0;
  
  while($left <= $right){
    
    $mid = floor(($left+$right)/2);
    
    if($a[$mid]==$target){
 
      $found = $mid;
      break;
    }
    else if($a[$mid]<$target){
      
      $left = $mid +1;
      
    }
    else {
  
      $right = $mid -1;
    }
     
  }

  if($found != -1){
    
    echo "Target found";
    
  }




?>