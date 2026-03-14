<?php
/* কিভাবে class লিখতে হয় এবং class এর ভেতর property লিখতে হয় ,
 functionকিভাবে লিখতে হয় আর function/ Methode এর বাইরে থেকে object create করে 
 output দেখাতে হয় */

class student{
    public $name ;
    public $roll;
    public $subject;
    public $id;
    public $class;

    
    function details($roll, $name, $subject,$n){
            $this-> roll = $roll;
            $this -> name = $name;
            $this -> subject = $subject;
            $this -> id = $n;

   return "Roll is : ".$this-> roll . "\n"."Name is : ". $this -> name 
   ."\n"."Subject : ". $this -> subject."\n"."ID No : ". $this -> id ;
    }
}
echo "Input\n";
$a = readline("Roll : ");
$b = readline("Name : ");
$c = readline("Subject : ");
$d = readline("Id : ");
$pavel = new student();
echo "Output\n\n\n";
echo $pavel -> details($a,$b,$c,$d);


?>