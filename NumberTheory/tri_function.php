<?php
// triangle area of function

function triangle($a,$b){

    $try = 1/2*($a*$b);
    return $try ;

}

fscanf(STDIN,"%d %d",$a,$b);

echo triangle($a,$b);


?>