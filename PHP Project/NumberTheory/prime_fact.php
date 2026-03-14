<?php

//  Prime Factorization 
// কিভাবে একটি একটি নাম্বার কে কি কি প্রাইম নাম্বার আর কত বার ভাগ করা যাই ।
//  example   48 ------ 2^4 * 3^1 = 48 কিভাবে করা যাই । 

fscanf(STDIN,"%d",$n);

    for($i = 2; $i <= $n; $i++){
     
                 if($n % $i == 0 ){

                     $count= 0;
                       
                    while($n % $i == 0){ 
                         $count++;             
                        $n = $n / $i;              
        }
        echo $i ."^".$count;
    } 
        echo "*";
    }



?>