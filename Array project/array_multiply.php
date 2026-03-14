<?php

fscanf(STDIN,"%d %d",$r1,$c1);
fscanf(STDIN,"%d %d",$r2,$c2);

while($c1 != $r2){
  
  echo "Error !";
  exit;
  
}

for($i = 0; $i < $r1; $i++  ){
  for($j = 0; $j< $c1; $j++  ){
    fscanf(STDIN,"%s\n",$a[$i][$j]);
    
  }
}

for($i = 0; $i < $r2 ; $i++  ){
  for($j = 0; $j < $c2; $j++ ){
    fscanf(STDIN,"%s\n",$b[$i][$j]);
   

  }
}

$sum = 0;
for($i = 0; $i < $r1 ; $i++  ){
  
  for($j = 0; $j < $c2 ; $j++  ){
    
    for($k = 0; $k < $c1; $k++ ){
      
    $m[$i][$j] = $a[$i][$k] * $b[$k][$j];
      
      $sum += $m[$i][$j];
    }
    echo "$i---$j---";
    echo $sum;
    echo"\n";
    $sum = 0;
  }
  
  
}

?>