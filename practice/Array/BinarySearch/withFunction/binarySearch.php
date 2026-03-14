<?php
    
    function binarySearch($arr,$target){
      
      $low =0;
      $high = count($arr)-1;
      
      while($low <= $high){
        $mid = floor(($low+$high)/2);
        
        if($arr[$mid]==$target){
         
         return $mid;
        }
        else if($arr[$mid]<$target){
         
          $low = $mid+1;
          
        }
        else{
          $high = $mid -1;
        }
        
      }
      return -1;
    }


  $array = [1,2,3,4,5,6,7,8,9,10];
  $target = 22;
  $arr = binarySearch($array,$target);

  if($arr != -1){
    
    echo $arr;
  }
  else{
    echo"Nothing";
  }

?>