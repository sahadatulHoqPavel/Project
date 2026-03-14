<?php
// Method Overriding 

class A{

public $name ;
public $age ;

public function info()
{   
    echo $this-> name."\n".$this-> age;
}

}

class B extends A{
    public $name ;
    public $age ;
    public $address ;
  
    public function info()
    {
        echo $this-> name."\n".$this-> age."\n".$this-> address;
    }
}

$pav = new A();
$pav-> name = "pavel";
$pav -> age = 25;
$pav-> info();
echo "\n";
$pa = new B();
$pa-> name = "pavel";
$pa -> age = 25;
$pa -> address = "Jolil";
$pa-> info();
?>