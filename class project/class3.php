<?php
// কিচাবে class এর মধ্যে construct and Destruct function লিখতে হয় এবং তা বাইরে থেকে কিভাবে 
// access কর‍্তে হয় তা দেখানো হলো

    class student{
            public $name ;
            public $age ;
            public $roll;
            public $group;

        function  __construct ($name , $age,$roll){
                $this -> name = $name;
                $this -> age = $age;
                $this -> roll = $roll;

        }
        function __destruct(){
             echo "Name : ".$this -> name ."\n"."age : ". $this -> age .
             "\n"."roll : ". $this-> roll;


        }

    }
    echo "Input--\n";
    $a = readline("");
    $b = readline("");
    $c = readline("");
    echo "Output -- \n";
    $pavel = new student($a,$b,$c);
   




?>