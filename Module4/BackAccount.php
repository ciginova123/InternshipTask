<?php
    class BankAccount{
        private $ballance;

        public function deposit($amount){
            if($amount > 0){
                $this->ballance += $amount;
            }
        }

        public function getBalance(){
            return $this->ballance;
        }

    }

    $account = new BankAccount();
    $account->deposit(2000);
    echo $account->getBalance();
?>