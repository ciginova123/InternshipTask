<?php

interface Payment {

    public function pay($amount);

}

class UpiPayment implements Payment {

    public function pay($amount) {

        echo "UPI Payment: " . $amount;

    }

}

class CardPayment implements Payment {

    public function pay($amount) {

        echo "Card Payment: " . $amount;

    }

}

$upi = new UpiPayment();

$card = new CardPayment();

$upi->pay(500);

echo "<br>";

$card->pay(1000);

?>