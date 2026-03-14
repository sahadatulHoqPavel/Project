<?php

  class Queue{
    
    public $arr =[];
    public $capacity;
    public $rear;
    public $front;
    
    
    public function __construct($size){
      
      $this->capacity = $size;
      $this->rear = -1;
      $this->front = 0;
      
      
    }
    
    public function enqueue($value){
      
      if($this->rear == $this->capacity-1){
        
        echo "Queue Overflow \n";
        
        
      }
      $this->rear++;
      $this->arr[$this->rear] =$value;
      
    }
    
    public function dQueue(){
      if($this->front > $this->rear){
        echo "Queue Underflow \n";
        return -1;
      }
      return $this->arr[$this->front++];
      
    }
    
    public function peek(){
      
      if($this-> front>$this->rear){
        echo "Queue is Empty \n";
        return -1;   
      }
      
     return $this->arr[$this->front];
      
    }
    
    public function isEmpty(){
      return $this->front > $this->rear;
      
    }
     public function size(){
       echo "front: ".$this->front."\n";
      return ($this->rear - $this->front)+1;
      
    }
        
    
  }



  $obj = new Queue(5);
  echo $obj->enqueue(10);
  echo $obj->enqueue(20);
  echo $obj->enqueue(30);
  
  
  
    echo "Insert : ".$obj->peek()."\n";
    echo "Removed : ".$obj->dQueue()."\n";
    echo "Size : ".$obj->size()."\n";
    
    echo "Insert : ".$obj->peek()."\n";
    echo "Removed : ".$obj->dQueue()."\n";
    echo "Size : ".$obj->size()."\n";
    
    
    echo "Insert : ".$obj->peek()."\n";
    echo "Removed : ".$obj->dQueue()."\n";
    echo "Size : ".$obj->size()."\n";








?>