<?php
// Shieve of Eratosthense 
// 1 হতে n সংখক সংখ্যা পর্যন্ত প্রাইম সংখ্যা পর্যন্ত প্রিন্ট করো


echo "Input"."\n";
 fscanf(STDIN,"%d",$n);


 for($i = 1; $i<= $n; $i++){
        $a[$i] = 0; // false ও লিখা যেতে পারে

 }

 for($i = 2; $i*$i<= $n; $i++){
    if($a[$i]== 0){
        for($j = $i *$i; $j<= $n; $j+=$i){
                $a[$j]= 1; // true ও লিখা যেতে পারে

        }
    }

 }
 echo "\n"." Output"."\n";
for($i = 2; $i <= $n; $i++){
    if($a[$i]== 0){
            echo $i."\n";
    }
}
?>