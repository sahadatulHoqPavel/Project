<?php

  fscanf(STDIN,"%d",$n);
  echo"\n";
  $a=[];
  for($i=0;$i<$n;$i++){
    
    fscanf(STDIN,"%s",$a[$i]);
    echo"\n";
    
  }
  
  $max = $a[0];
  for($i=1;$i<$n;$i++){
    
    if($max < $a[$i]){
      
        $max = $a[$i];
      
    }
    
  }
  
  echo "Ans= ".$max;
  

?>