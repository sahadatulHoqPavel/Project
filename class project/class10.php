<?php
// abstract class প্রসঙ্গ নিয়ে আলোচনা।।
// abstract class এর মধ্যে আপনি aleast একটি abstract function create কর‍তে হবে। 
// abstract function এ আপনি declare করতে পারবেন কিন্তু implement করা যাবে না/।
//  আপনাকে must child class থেকে implement করতে হবে।
//  abstract function এ আপনি অন্য function use করতে পারবেন। 
 abstract class man{
     public $name;
     public $age;
      public function __construct($a,$b){    // parent class এ __constructor function  create
        $this -> name = $a;
        $this -> age = $b ;
    }
    abstract function message();        // abstract function declare but not implement 
   
    public function _info(){            // other function create ...

        echo "\nPavel Sahdat\n";        
    }

}

 class man2 extends man{            // Child class create

    public function message(){       //  abstract function implement and other function call.
        parent:: _info();
        return $this->name ."\n".$this-> age;

    }

 }
//  $zak = new man();
// echo  $zak -> info();

 $pav = new man2("pavel",26);
//  $pav -> info("pavel",25);
 echo $pav -> message();



?>