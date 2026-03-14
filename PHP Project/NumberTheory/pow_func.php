<?php

function squar($a,$b){
       
        $sum = 1;

            for($i = 1; $i <= $b ; $i++){
                    $sum = $sum * $a;
                    
            }
            return $sum;
}

fscanf(STDIN,"%d %d",$z,$x);

echo squar($z,$x);



?>