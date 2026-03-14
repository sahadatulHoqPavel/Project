<?php

  // Standerd way কিভাবে এ্যারে ইনপুট নেয়া যাই

  echo"Input Number: ";
  fscanf(STDIN,"%d",$n);
  echo"\n";
  
  for($index=0;$index<$n;$index++){
    
    echo "Input Index: ".$index+1; // 0+1=1,1+1=2 increament হইছে
    echo"\n";
    fscanf(STDIN,"%s",$a[$index]);
    echo"\n";
    
  }
  
  


?>