<?php

/**
 * How to Find Strong Number
 * n = 145 = 1 of factorial answer is  = 1 
 *         = 4 of factorial answer is  = 24
 *         = 5 of factorial answer is  = 120
 *  Total  =                           = 145
 *  */ 

fscanf(STDIN,"%d",$n);
$temp = $n;
$sum = 0;
while((int)$temp!=0)
{
   $fact = 1;
    $rem = (int)$temp%10;
    echo $rem."---\n";
    for($i=1;$i<=$rem;$i++)
    {
        $fact = (int)$fact*$i;
        
    }
    $sum +=$fact;
    $temp= (int)$temp/10;
}

echo (int)$sum."\n";


?>