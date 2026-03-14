<?php

// কিভাবে constant and static function ব্যবহার কর‍তে হয় তা দেখানো হলো...

class addition{

    const NAME = "Pavel";
    public static $age = "28";


public function nam(){

  echo "Name is : ". addition :: NAME ."\n";
echo "Age is : ". self:: $age  ;
}
}
$pav = new addition();

addition :: nam();
 

?>