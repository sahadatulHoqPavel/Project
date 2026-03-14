<?php
//How to use  Pattern Character type data

fscanf(STDIN,"%d",$n);

for($row=1;$row<=$n;$row++){
    for($col=1;$col<=$row;$col++){
        echo chr($row+122);
    }
    echo"\n";
}

?>