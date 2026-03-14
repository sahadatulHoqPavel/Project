<?php
// Static Mathode ব্যবহার করে কিভাবে একটি class create করা যাই।।

class vehicle {
        public static $name = "Organic Bus"; // Use Static mathode
        public $vehicle_name;
        public $seat;

        function __construct($vehicle_name,$seat){
                $this -> vehicle_name=$vehicle_name;
                $this-> seat=$seat;
        }
        function __destruct(){
                echo self:: $name ."\n". $this-> vehicle_name."\n".$this-> seat."\n"; 

        }

}
$organic = new vehicle("Mamar Gari",20);
$organic = new vehicle("Sofiq er Gai",50);
$organic = new vehicle("Raisul er Gari",30);
?>