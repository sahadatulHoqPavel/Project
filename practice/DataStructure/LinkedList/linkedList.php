<?php

class Node {
    public $data;
    public $next;

    function __construct($data) {
        $this->data = $data;
        $this->next = null;
    }
}

class LinkedList {
    public $head;

    function __construct() {
        $this->head = null;
    }

    // Insert node at end
    function insert($data) {
        $newNode = new Node($data);
        if ($this->head == null) {
            $this->head = $newNode;
            return;
        }
        $temp = $this->head;
        while ($temp->next != null) {
            $temp = $temp->next;
        }
        $temp->next = $newNode;
    }

    // Display list
    function display() {
        $temp = $this->head;
        while ($temp != null) {
            echo $temp->data . " -> ";
            $temp = $temp->next;
        }
        echo "NULL\n";
    }
}

// Example usage
$list = new LinkedList();
$list->insert(10);
$list->insert(20);
$list->insert(30);
$list->display();   // Output: 10 -> 20 -> 30 -> NULL
?>
