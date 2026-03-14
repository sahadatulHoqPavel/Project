<?php


class sum {
    public $n ;
    public function __construct (...$n){
        $this -> n = $n;
    }
   
    public function sum (){
        $sum = 0;
        $sum += $this-> n;
        return $sum;
    }
  
}
$s = new sum(5,6,9,8);
$s -> sum();
?>