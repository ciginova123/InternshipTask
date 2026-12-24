<?php
class BankAccount{
    public $accountNumber;
    public $accountHolder;
    public $balance;
    public function __construct($accountNumber, $accountHolder, $balance){
        $this->accountNumber = $accountNumber;
        $this->accountHolder = $accountHolder;
        $this->balance = $balance;
    }
        public function deposit($amount){
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Amount Deposited Successfully <br>";
        } else {
            echo "Invalid Deposit Amount <br>";
        }
    }
    public function withdraw($amount)
    {
        if ($amount <= 0) {
            echo "Invalid Withdrawal Amount <br>";
        } elseif ($amount > $this->balance) {
            echo "Insufficient Balance <br>";
        } else {
            $this->balance -= $amount;
            echo "Amount Withdrawn Successfully <br>";
        }
    }
    public function checkBalance()
    {
        echo "Account Holder: " . $this->accountHolder . "<br>";
        echo "Account Number: " . $this->accountNumber . "<br>";
        echo "Available Balance: " . $this->balance . "<br>";
    }
}
$account = new BankAccount(123456, "Arjun", 10000);
$account->checkBalance();
echo "<br>";
// $account->deposit(5000);
$account->withdraw(2000);
echo "<br>";
$account->checkBalance();
?>