<?php

//একটি সংখ্যার  Divisor কিভাবে বের করতে হয় তা দেখানো হলো...
// n তম সংখ্যা দেয়া থাকবে তার Divisor বের করতে হবে... 
 
fscanf(STDIN,"%d",$n); //24 = 2*


$count = 0;

for($i = 1; $i*$i <= $n; $i++){
    
    if($n % $i == 0){
        echo "$i"."\n";
    $count+=2;

    }
    if($i *$i == $n){
        $count--;
    }
}
echo $count;




?>