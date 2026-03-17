<?php
//Bank related project
class BankDetails
{
    static public $bankName = "Bank Asia Limited";
    protected $name ;
    private $accountNumber;
    private $balance ;
    static private  $numOfAccount = 18095;
    // private $withdrawAmount;
    
    public function __construct(string $name)
    {
        $this-> name = $name;
        $this->balance = 0;
        self :: $numOfAccount++;
        $this-> accountNumber = self :: $numOfAccount;
    }
    public function addMoney($submitAmount){
        $this-> balance = $this-> balance + $submitAmount;
    }
    public function withdraw($withdrawAmount){
        $this-> withdrawAmount= $withdrawAmount;
        $this-> balance = $this-> balance -  $this->withdrawAmount;
      if($this-> balance <= 0){
        exit;
      }else{
        $this-> balance;
      }
    }
    // Output function 
    public function getBankDetails(){
        return  "Bank Name : ". self :: $bankName."\n"."Account Name : ". $this-> name."\n".
        "Account Number is : ". $this-> accountNumber."\n";
    }
    public function totalBalance(){
        return "This Balance is : ". $this-> balance."\n";
    }
    
    public function withdrawMoney(){
         return "Withdraw Amount : ".$this->withdrawAmount."\n"."New Balance is : ".
        $this-> balance."\n";
    }
}



$obj = new BankDetails("Sakib Chowdhury");
echo $obj -> getBankDetails();
$obj-> addMoney(500);
echo $obj -> totalBalance();
$obj-> addMoney(500);
echo $obj -> totalBalance();
$obj -> withdraw(1100);
echo $obj-> withdrawMoney();
// $obj-> addMoney(100);
// echo $obj -> totalBalance();
// $obj -> withdraw(500);
// echo $obj-> withdrawMoney();
echo "\n\n";
// $obj = new BankDetails("Virat");
// echo $obj -> getBankDetails();
// $obj-> addMoney(50);
// echo $obj -> totalBalance();
//  $obj-> addMoney(150);
//  echo $obj -> totalBalance();
//  $obj -> withdraw(190);
// echo $obj-> withdrawMoney();
// echo "\n\n";


?>