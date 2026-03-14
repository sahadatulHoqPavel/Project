<?php
  
//   Fibonnachi Series 0+1 =1, 1+1=2,2+3=5

  fscanf(STDIN,"%d",$n);
    
  $number1=$n1=0;
  $number2=$n2=1;
  $count=0;  
  while($count<=$n){
    
    if($count<=1){
      $fibo=$count;
    }
        else{
        $fibo = $number1+$number2;
        $number1=$number2;
        $number2=$fibo;
        
      }
    echo $count."--".$fibo."\n";
     $count++;
  }
  
?>