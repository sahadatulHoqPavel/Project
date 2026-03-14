<?php

fscanf(STDIN,"%d",$n);

for($row=1;$row<=$n;$row++){
    for($col=1;$col<=$n-$row;$col++){
     
        echo " ";
    }
    for($j=1;$j<=$row;$j++){
          echo"*";
    }
    echo"\n";
}

?>