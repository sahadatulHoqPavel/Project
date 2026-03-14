<?php
// এখানে parent class কে কিভাবে child class থেকে call করতে হয়...তা দেখানো হলো।।
// আর কোন class আগে  কল হবে তা দেখানো হলো... 
class class1{
        public $num;
        public function __construct(){
                 $this -> num=5;
                echo "Pavel";

        }
}

class class2 extends class1{

        public function __construct(){
                
              
                parent :: __construct();
                echo " Sahdat";
            $this-> num=10; // যদি num = 10... parent constructor কে কল দেয়ার পর থাকে তাহলে।।
                            // Output 10 আসবে ...আর আগে থাকলে 5 আসবে...।।
                
        }

} 
$pav = new class2();
 echo $pav-> num;




?>