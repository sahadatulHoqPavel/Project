<?php

// How to Find Prime Number 1 to n number only loop(iteration) use

echo "Please Give a Integer Number \n";
fscanf(STDIN,"%d\n",$n);

for($i=1;$i<=$n;$i++){
    $count=0;
    if($i<=1){
        $count++;
        // echo "$count\n";
        }
    else{
        for($j=2;$j<=sqrt($i);$j++){
         
            if($i%$j==0){
            $count++;
            break;
            }
        
        }
    }
        if($count ==0){
        echo"Prime Number : $i\n";
        }

}
?>