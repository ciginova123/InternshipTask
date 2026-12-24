<?php

abstract class Payment
{

    abstract public function pay($amount);

}

class UpiPayment extends Payment
{

    public function pay($amount)
    {

        echo "Payment of $amount using UPI";

    }

}

$obj = new UpiPayment();

$obj->pay(500);

?>