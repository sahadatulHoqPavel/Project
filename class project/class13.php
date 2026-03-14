<?php

// trait use করে কিভাবে একটি class create করতে হয়।।

trait Fruits{                       // trait একটা class নিলাম 
    public function fruits1(){      
        echo "This is Banana\n";
    }

}
trait Fruits2{                      // 2nd trait class create করলাম ...
    public function fruits1(){
        echo "This is Mango \n";
    }

}

class AllFruits3{                   // class create করে কিভাবে trait কে use করা যাই ।।                 
    use Fruits ,Fruits2{            // ২টা class কে একসাথে access করা হলো।।
        Fruits :: fruits1 insteadOf fruits2 ;
        Fruits2 :: fruits1 as fr2;
    }

}

// $banana = new AllFruits();
// $apple = new AllFruits2();
// $banana-> fruits1();
// $apple-> fruits1();
$mango = new AllFruits3();
$mango -> fruits1();
$mango-> fr2();
?>