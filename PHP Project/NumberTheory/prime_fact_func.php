<?php
// prime factorization কিভাবে function দিয়ে করা হয়, তা দেখানো হলো 
function prime_fact($prime){
            
            for($i = 2; $i <= $prime; $i++){
                
                if($prime % $i == 0){
                    $count = 0;
                    while($prime % $i == 0){
                            $count++;
                            $prime = $prime / $i;
                    }
                    echo $i ."^".$count ." * " ;
                }
               
            }
           
}
fscanf(STDIN,"%d",$n);
prime_fact($n);
echo "\n";
fscanf(STDIN,"%d",$k);
prime_fact($k);
?>