<?php
// Modular Arithmatic 
// কিভাবে একটি সংখ্যার factorial এর Mod বের করতে হয় বা ভাগশেষ বের করতে হয়

fscanf(STDIN,"%d %d",$n,$k);
$fact = 1;

for($i = 1; $i <= $n; $i++){
    
    $fact = ($fact * $i) % $k ;


}
echo $fact;




?>