<?php

fscanf(STDIN,"%d",$n);

for($row=$n;$row<=1;$row--){
    for($col=1;$col<=$row;$col++){
        echo"*";
    }
        echo "\n";
}

?>