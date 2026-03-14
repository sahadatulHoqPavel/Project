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
      echo "Index : ".$this->rear."?  ";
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
    
    
    
  }

  $obj = new circularQueue(5);
  echo "Insert : ".$obj->enqueue(10)."\n";
  echo "Insert : ".$obj->enqueue(20)."\n";
  echo "Insert : ".$obj->enqueue(30)."\n";
  
  echo "Removed : ".$obj->dequeue()."\n";
  echo "Removed : ".$obj->dequeue()."\n";
  
  echo "Insert : ".$obj->enqueue(40)."\n";
  echo "Insert : ".$obj->enqueue(45)."\n";
  echo "Insert : ".$obj->enqueue(50)."\n";
  echo "Insert : ".$obj->enqueue(55)."\n";
  echo "Insert : ".$obj->enqueue(60)."\n";





?>