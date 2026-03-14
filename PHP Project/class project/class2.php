<?php

/* কিভাব class এর মধ্যে property set করে and function এর মাধ্যমে বাইরে 
থেকে কল করতে হয় তা দখেনো হলো*/


class man{
    public $name ;       // Properties
    public $age ;         // Properties
    public $height;
    public $address;

function info($s, $y){          
        return $s +$y;
}
}
echo "Input \n";
$pav = readline("");  
$ag = readline();
fscanf(STDIN,"%d %d",$n,$x);

echo "Output \n\n";
$pavel = new man();           // Object Create
 $pavel-> name = $pav;        // 
    echo "Name = ". $pavel-> name;
    echo "\n";
    $pavel -> age = $ag;
    echo "Age = ".$pavel -> age;
echo "\n";
    echo "Total Equal is = ".$pavel -> info($n,$x);

?>