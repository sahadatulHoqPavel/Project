<?php
  
  class circularQueue{
    
    public $arr = [],$size,$capacity,$front,$rear;
    
    public function __construct($n){
      
      $this->capacity = $n;
      $this->front = 0;
      $this->rear = -1;
      $this->size = 0;
      
      
    }
    
    public function enqueue($value){
      
      if($this->size == $this->capacity){
        echo "Queue Is Full \n";
        return;
        
      }
      $this->rear = ($this->rear +1) % $this->capacity;
      // echo "Index : ".$this->rear."?  ";
      $ar = $this->arr[$this->rear]=$value;
      $this->size++;
      return $ar;
    }
    
    
    public function dequeue(){
      if($this->size == 0){
        echo "Queue is Empty  \n";
        return -1;
      }
      $result = $this->arr[$this->front];
      $this->front = ($this->front+1) % $this->capacity;
      $this->size--;
      return $result;
      
    }
    
    public function display(){
      $i= $this->front;
      if($this->front == -1 && $this->rear == -1){
        echo "Queue is empty";
        
      }
      else {
        while($i != $this->rear){
          
          echo $i.". ".$this->arr[$i]."\n";
          $i = ($i+1)% $this->capacity;
        }
        echo $this->rear.". ".$this->arr[$this->rear]."\n";
        
      }
      
    }
    
  }

  $obj = new circularQueue(5);
  $obj->enqueue(10)."\n";
  $obj->enqueue(20)."\n";
  $obj->enqueue(30);
  $obj->dequeue();
  $obj->dequeue();
  
  $obj->enqueue(40)."\n";
  $obj->enqueue(50)."\n";
  $obj->enqueue(60)."\n";
  $obj->enqueue(70)."\n";
  $obj->display();




?>