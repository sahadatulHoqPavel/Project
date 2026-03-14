<?php
class math{

    public $n;
    function number($n){
        // $this-> n= $n;// Use sqrt(), abs(), 
        echo $this-> n =round($n)."\n";
        echo $this-> n = abs($n)."\n";
        echo $this-> n = pow($n,2)."\n";
        echo $this-> n = sqrt($n)."\n";
        // echo $this-> n = pi ."\n";
        echo $this-> n = log($n) ."\n";

    }
}
$pav =new  math();
$pav -> number(9);



?>