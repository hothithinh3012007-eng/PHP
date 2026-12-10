<?php

abstract class Payment
{
    abstract public function pay($amount);
}

class VisaPayment extends Payment
{
    public function pay($amount) { return $amount . ' qua Visa'; }
}

class MomoPayment extends Payment
{
    public function pay($amount) { return $amount . ' qua MoMo'; }
}

class PaypalPayment extends Payment
{
    public function pay($amount) { return $amount . ' qua PayPal'; }
}

$amount = (int) $_POST['amount'];
$method = $_POST['method'];
$payments = [
    'visa' => new VisaPayment(),
    'momo' => new MomoPayment(),
    'paypal' => new PaypalPayment(),
];
$paymentMessage = $payments[$method]->pay($amount);
require __DIR__ . '/Ketqua.php';
