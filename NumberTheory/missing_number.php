<?php
// 1st step
// Missing Number $a = (1,2,4,5,6);

fscanf(STDIN,"%d",$n);

for($i = 0; $i < $n; $i++){
    fscanf(STDIN,"%s\n",$a[$i]);
}

for($i = $a[0]; $i <= $a[$n-1];$i++){
    echo $i.",";
}

//2nd step

fscanf(STDIN,"%d",$n);

for($i = 0; $i < $n; $i++){
    fscanf(STDIN,"%s\n",$a[$i]);
}

for($i = $a[0]; $i < $a[$n-1];$i++){
    echo $i+1 .",";
}



?>