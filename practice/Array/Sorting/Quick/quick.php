<?php
	// QuickSort
	function swap(&$arr,$i,$j){
	 
    	  $temp = $arr[$i];
    	  $arr[$i] = $arr[$j];
	      $arr[$j] = $temp;
	}
	
	
	function partition(&$arr,$left,$right){
	  $pivot = $arr[$right];
	  $i = $left-1;
	  
	  for($j=$left;$j<$right;$j++){
	    if($arr[$j]<=$pivot){
	      $i++;
	      swap($arr,$i,$j);
	    }
	    
	  }
	  swap($arr,$i+1,$right);
	  return ($i+1);
	  
	}
	
	
	function quickSort(&$arr,$left,$right){
	  
	  if($left<$right){
	   
	    $pi = partition($arr,$left,$right);
	    quickSort($arr,$left,$pi-1);
	    quickSort($arr,$pi+1,$right);
	  }
	  
	  
	  
	}
	
	
	$arr=[];
    echo "Input Number: ";
	fscanf(STDIN,"%d",$n);
	 echo "Input Array Items : \n";
	for($i=0;$i<$n;$i++){
	  fscanf(STDIN,"%d",$arr[$i]);
	  
	}
	quickSort($arr,0,$n-1);
	echo "Output : \n";
	foreach($arr as $value){
	  
	  echo $value." ";
	}
	
	
	
	
?>