<?php
    // Buuble Sort
  // $a = [3,1,5,2,36,13,31,19];
  echo "Input Number: \n";
  fscanf(STDIN,"%d \n",$n);
  echo "Input Array Items: \n";
  for($i=0;$i<$n;$i++){
      fscanf(STDIN,"%s",$a[$i]);
  }
  // $n=count($a);
  
  for($i=0;$i<$n;$i++){
    
    for($j=0;$j<$n-$i-1;$j++){
      
      if($a[$j]>$a[$j+1]){
      
      $temp = $a[$j];
      $a[$j]=$a[$j+1];
      $a[$j+1] = $temp;
        // echo $i." ".$j."   ".$a[$j]."\n";
        
      }
      
    }
    
  }
  echo "OutPut \n";
  for($i=0;$i<$n;$i++){
    echo $a[$i]."\n";
    
    
  }
  
?>