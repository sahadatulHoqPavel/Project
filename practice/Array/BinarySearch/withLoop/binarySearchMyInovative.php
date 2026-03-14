<?php 
    
  $a=[2,4,5,6,7,8,9,10,11];
  
  $lw = 0;
  $h = count($a)-1;
  $target = 59;
  $c=0;
    while($lw<=$h){
      
    $mid = floor(($lw+$h)/2);
    
    if($a[$mid]==$target){
      $c++;
      break;
      
    }
    if($a[$mid]<$target){
      // echo $mid."\n";
      $lw = $mid+1;
    }
    else{
      // echo $mid."\n";
      $h =$mid-1;
    }
      
      
    }
    // echo "dfdf";
  if($c != 0){
    echo $c. " Find the value = ".$target;
    
  }
  else {
    echo $c." Not Find";
  }
    
?>