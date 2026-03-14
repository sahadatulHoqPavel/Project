<?php 

$arr = [];
echo "Input Number : ";
fscanf(STDIN,"%d",$n);
echo "Input Array Items : ";
for($i=0;$i<$n;$i++){
    fscanf(STDIN,"%d",$arr[$i]);

}
echo "Input Rotate this Num: ";
fscanf(STDIN,"%d",$k);

for($i=0;$i<$k;$i++){
    $first = $arr[0];

    for($j=0;$j<$n-1;$j++){
        $arr[$j]=$arr[$j+1];
    }
    $arr[$n-1] = $first;
}

foreach($arr as $value){
    echo $value." ";

}



?>