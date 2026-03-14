<?php

  class Stack{
    
      public $arr = [];
      public $top;
      public $capacity;
      
      public function __construct($n){
        $this->top = -1;
        $this->capacity = $n;
      }      

    
    public function push($value){
        
        if($this->top == $this->capacity-1){
          echo "stack Overflow";
          
          
        }
        else{
            $this->top++;
          $this->arr[$this->top] = $value;
          echo "Insert Value: ".$value."\n";
        
          
        }
        
        
        
      }
    
    
     public function pop(){
        if($this->top == -1)
        {
          echo "Stack Underflow";
          
        }
          echo "Popped :"."\n";
          $this->top--;
        
      }
    
    
     public function display(){
      if($this->top == -1){
        echo "stack is UnderFlow";
        
      }
      
      else{
        echo "Stack Elements: ";
       for($i=0;$i<=$this->top;$i++){
        echo $this->arr[$i]." ";
         
         
       }
        
      }
      echo "\n";
    }
 

  }

    $stck = new Stack(2);
    $stck->push(5);
    $stck->push(2);
    $stck->display();
    $stck->pop();
    $stck->display();


?>