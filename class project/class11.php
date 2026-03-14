<?php
// Interface অনেক বা  multiple Inheritance Support করে। 
// Interface  এ শুধুমাত্র abstract function ব্যবহার হয়। 
// Interface এ কোনো implement করা হয় না। শুধু Declare করা হয়। 
//  Interface এ কোনো Property / Variable Declare করা যাবে না। 
// Interface এ কোনো Constructor ব্যবহার করা যাবে না। 
// Interface এ সবসময় public থাকবে

interface sum{                  // 1st Interface Create
function ab($a,$b);
}   
interface multi{                 // 2nd Interface Create
    public function cd($c,$d);
}
interface sub{                   // 3rd Interface Create
    public function ef($e,$f);
}
class calculation implements sum,multi,sub{     // Implementation // use implements keyword
    public function ab($a,$b){
        $this-> a = $a;
        $this-> b=$b;
        $sum = $this->a + $this->b;
        return "Equal is Sum : ". $sum ;
    }
    public function cd($c,$d){
        $this-> c = $c;
        $this-> d=$d;
        $multi = $this->c * $this->d;
        return "Equal is Multiple : ". $multi ;
    }
    public function ef($e,$f){
        $this-> e = $e;
        $this-> f=$f;
        $sub = $this->e - $this->f;
        return "Equal is Subs  : ". $sub ;
    }
}
// Object Create...

$sums = new calculation();
echo $sums-> ab(1,1);
echo "\n";
$multiple = new calculation();
echo $multiple -> cd(5,5);
echo "\n";
$subs = new calculation();
echo $subs-> ef(10,5);
?>