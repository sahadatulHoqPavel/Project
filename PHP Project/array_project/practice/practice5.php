<?php

//  How to 2D array input or Output

  echo "Matrix no : 1 Input a Row Column \n";
  fscanf(STDIN,"%d %d",$row1,$col1);
  echo "\n";
  $matrix1=[];
  for($i=0;$i<$row1;$i++){
    
    for($j=0;$j<$col1;$j++){
      echo $i." ".$j."= ";
      $matrix1[$i][$j] = fscanf(STDIN,"%d",$a[$i][$j]);
      
    }
  }
  
  echo "Matrix No; 2 Input a Row Column \n";
  fscanf(STDIN,"%d %d",$row2,$col2);
  echo "\n";
  $matrix2=[];
  for($i=0;$i<$row2;$i++){
    
    for($j=0;$j<$col2;$j++){
      echo $i." ".$j."= ";
     $matrix2[$i][$j] = fscanf(STDIN,"%d",$a[$i][$j]);
      
    }
  }
  $matrixSum = [];
  echo "Output Matrix \n";
  for($i=0;$i<$row1;$i++){

    for($j=0;$j<$col1;$j++){
      
     $matrixSum[$i][$j]=  $matrix1[$i][$j]+$matrix2[$i][$j];
       
    }
    echo("\n");
  }
  

?>