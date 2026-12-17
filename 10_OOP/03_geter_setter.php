<?php

class Bank{
    private float $balance;
    public function __construct(){
        $this->balance = 0.0;

    }
    public function getBalance(){
        return $this->balance;

    }
    public function Deposit(float $amount){
        if($amount>0){
            $this->balance += $amount;
        }else{
            echo "Deposit amount must be positive. <br>" ;
        }
    }
    public function withdraw(float $amount){
        if($amount>0 && $amount <= $this->balance){
            $this->balance -= $amount;
        }else{
            echo "Not enough money <br>";
        }
    }
}
$myAcc = new Bank();
$myAcc-> Deposit(100.0);
$myAcc-> Deposit(150.0);
$myAcc-> Deposit(100.0);
$myAcc-> Deposit(20);
$myAcc-> withdraw(700);

echo "Balance : ",$myAcc->getBalance()."$";
?>