<?php

// Print the kth Digit...
// একটি দুটি Number এর squar বের করে K তম ইন্ডেক্সট চেক করতে হবে।
// example a = 3 , b = 3..
fscanf(STDIN,"%d %d %d",$a,$b,$k);
$s = 1;
for( $i = 1; $i <= $b; $i++ ){

$s *= $a;
}
$count = 0;
while($s >= 1){
   $r = $s % 10;
   $s = $s / 10;
   $count++;
 
 if($count == $k){
   echo $r." ,,".$count;
   break;
 }
}

?>