<?php

fscanf(STDIN,"%d",$n);

for($row=1;$row<=$n;$row++){
   
    for($col=1;$col<=$n;$col++){
      
      if($col==1 || $col== $row || $row==$n){
        
        echo "*";
      }
      else{
        echo " ";
      }
        
    }

    echo"  \n";
}

?>