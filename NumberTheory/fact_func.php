<?php
// How to use factorial in function

function factorial($n){
        
    if($n == 1){
            return 1;
        }else{
            return $n* factorial($n-1);
        }
}
fscanf(STDIN,"%d",$f);

echo factorial($f);

echo "\n";
fscanf(STDIN,"%d",$k);

echo factorial($k);








?>