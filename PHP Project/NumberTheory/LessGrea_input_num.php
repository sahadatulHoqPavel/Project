<?php
    // কিভাবে একটি n সংখ্যক মান থেকে যদি কোনো array input বড় এবং ছোট এর ফাংশন
    
fscanf(STDIN,"%d",$n);

for($i = 0; $i < $n; $i++){
    fscanf(STDIN,"%d\n",$a[$i]);
      
}
for($i = 0; $i < $n; $i++){
   
    if($n <= $a[$i]){
        break;
    }
    echo $i."-".$a[$i]."\n";
}


?>