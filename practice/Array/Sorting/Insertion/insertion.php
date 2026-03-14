<?php
// Insertion Sort
 echo "Input Number: \n";
  fscanf(STDIN,"%d \n",$n);
  echo "Input Array Items: \n";
  for($i=0;$i<$n;$i++){
      fscanf(STDIN,"%s",$a[$i]);
  }

for($i=1;$i<$n;$i++){

    $key = $a[$i];
    $j = $i-1;
    while($j>=0 && $a[$j]>$key){
        $a[$j+1] = $a[$j];
        $j--;
    }
    $a[$j+1]= $key;
}
  echo "OutPut \n";
for($i=0;$i<$n;$i++){

    echo $a[$i]."\n";


}




?>