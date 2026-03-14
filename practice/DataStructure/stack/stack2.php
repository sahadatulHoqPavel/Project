<?php    
class Stack {

    public $capacity = 10;
    public $arr = [];
    public $top;

    // Constructor
    function __construct() {
        $this->top = -1;
        $this->arr = array_fill(0, $this->capacity, null);
    }

    // Push function
    function push($value) {

        if ($this->top == $this->capacity - 1) {
            echo "Stack Overflow\n";
        } else {
            $this->top++;
            $this->arr[$this->top] = $value;
            echo "Inserted: $value\n";
        }
    }

    // Pop function
    function pop() {

        if ($this->top == -1) {
            echo "Stack Underflow\n";
        } else {
            echo "Popped: " . $this->arr[$this->top] . "\n";
            $this->top--;
        }
    }

    // Display function
    function display() {
        if ($this->top == -1) {
            echo "Stack is Empty\n";
        } else {
            echo "Stack Elements: ";
            for ($i = 0; $i <= $this->top; $i++) {
                echo $this->arr[$i] . " ";
            }
            echo "\n";
        }
    }
}

// Create object
$stack = new Stack();

// Test stack operations
$stack->push(5);
$stack->push(2);
$stack->push(9);
$stack->push(5);
$stack->push(2);
$stack->push(9);
$stack->push(9);
$stack->push(5);
$stack->push(2);
$stack->push(9);
$stack->push(9);
$stack->display();

$stack->pop();
$stack->display();

?>
