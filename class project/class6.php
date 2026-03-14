<?php
// Override Inheritance Methode or Property ব্যবহার করে child class এ access ...

class grocery{

    public $rice;
    public $potato;
    public $suger;
    

     public function __construct($rice,$potato,$suger){
        $this -> rice = $rice;
        $this -> potato= $potato;
        $this -> suger = $suger;
        
    }
        public function harun_store(){

            return $this-> rice." ".$this->potato." ".$this->suger;
            
        }

}
// Parent Class Property or Methode কে  Child Class থেকে access কর যাই।। 
// $onion টি শুধু Child Class এ Property ঘোসনা করা হয়েছে


class grocery_2 extends grocery {        // Overridding Inheritance
    public $onion;                       // কিভাবে Override করতে করতে হয় ...।                 
    public function __construct($rice,$potato,$suger,$onion){
        $this -> rice = $rice;
        $this -> potato= $potato;
        $this -> suger = $suger;
        $this -> onion= $onion;
        
    }

   public function pavel_store(){
        
                 return $this -> harun_store()."WElcome ". "{ $this->onion }";

   }

}

$harun = new grocery_2("5kg","3kg","2kg","7kg");
 echo $harun-> pavel_store();

?>