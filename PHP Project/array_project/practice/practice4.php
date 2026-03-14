<?php

//  How to 2D array input or Output

  echo "Input a Row Column \n";
  fscanf(STDIN,"%d %d",$row,$col);
  echo "\n";
  for($i=0;$i<$row;$i++){
    
    for($j=0;$j<$col;$j++){
      echo $i." ".$j."= ";
      fscanf(STDIN,"%d",$a[$i][$j]);

      
    }
  }
  
  echo "Output Matrix \n";
  for($i=0;$i<$row;$i++){
    
    for($j=0;$j<$col;$j++){
      
      echo $a[$i][$j]." ";
      
    }
    echo("\n");
  }
  

?>