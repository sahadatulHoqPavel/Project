<?php
// Selection Sort
 echo "Input Number: \n";
  fscanf(STDIN,"%d \n",$n);
  echo "Input Array Items: \n";
  for($i=0;$i<$n;$i++){
      fscanf(STDIN,"%s",$a[$i]);
  }

for($i=0;$i<$n-1;$i++){
    $minI = $i;
    for($j=$i+1;$j<$n;$j++){

        if($a[$j]<$a[$minI]){
            $minI =$j;
        }

    }

    $temp = $a[$minI];
    $a[$minI]= $a[$i];
    $a[$i]=$temp;
 
}
  echo "OutPut \n";
for($i=0;$i<$n;$i++){
  
  echo $a[$i]."\n";
  
  
}

?>