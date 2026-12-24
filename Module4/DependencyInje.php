<?php

class Payment {

    public function pay() {

        echo "Payment Successful";

    }

}

class Order {

    private $payment;

    public function __construct(Payment $payment) {

        $this->payment = $payment;

    }

    public function placeOrder() {

        $this->payment->pay();

    }

}

$payment = new Payment();

$order = new Order($payment);

$order->placeOrder();

?>