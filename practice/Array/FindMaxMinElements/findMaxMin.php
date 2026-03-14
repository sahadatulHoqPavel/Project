<?php
	
	$arr = [15,10,20,14,25,12,5,9,36,19,39,28];
	$min = $arr[0]; //Assume 1st element is min
	$max = $arr[0]; // Assume 1st element is max
	
	for($i=0;$i<count($arr);$i++){
	  
	  if($arr[$i]<$min){
	    $min = $arr[$i];
	  }
	  if($arr[$i]>$max){
	   $max = $arr[$i];
	  }
	  
	}
	
	echo $min."   ".$max;
	
	
	
	
?>