<?php

// function of sheive of eratosthense


function seive($n){

    for($i = 0; $i < $n; $i++){
        $a[$i] = 0;
}
    
            for($i = 2; $i*$i < $n; $i++){
                if($a[$i] ==0){
                for($k = $i*$i; $k < $n; $k+=$i){
                    $a[$k] = 1;

                }
            }
            }

    for($i = 1; $i < $n; $i++){
        if($a[$i]== 0){
            echo $i."," ;
        }


    }


}
fscanf(STDIN,"%d",$sheive);

seive($sheive);










?>