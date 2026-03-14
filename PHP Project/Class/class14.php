<?php
// কিভাবে একটি function থেকে __construct কে access করতে পারা যাই।
// আমরা এখানে baz function থেকে bar function কে কল এবং 
//  foo এর ভ্যালু কে চেঞ্জ করছি

class Test
{
    private $foo;

    public function __construct($foo)
    {
        $this->foo = $foo;
    }

    private function bar()
    {
        echo 'Accessed the private method.';
    }

    public function baz(Test $other)
    {
        // We can change the private property:
        $other->foo = 'hello';
        var_dump($other->foo);

        // We can also call the private method:
        $other->bar();
    }
}

$test = new Test('test');

$test->baz(new Test('other'));
?>