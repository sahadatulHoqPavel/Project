<?php
//  How to use Overriding method in __constructor\

class Vehicle {
    public $color;
    public $weight;

    public function __construct(string $c, int $w ){
        $this-> color = $c;
        $this-> weight = $w;
    }
        public function display(){
            echo $this-> color."\n".$this-> weight;
        }
}

class Car extends Vehicle {
    public $brand;
    public function __construct( string $b){
            parent :: __construct("Toyota",10);
            $this-> brand = $b;
    }

        public function display(){
            echo parent:: display()."\n".$this-> brand;
        }
}
$pav = new Car("C");
$pav -> display();

?>