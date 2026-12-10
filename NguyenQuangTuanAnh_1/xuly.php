<?php

abstract class Payment {
    abstract public function pay($amount): void;
}

class VisaPayment extends Payment {
    public function pay($amount): void {
        echo "Thanh toán bằng thẻ Visa: " . $amount . " VND" . "<br>";
    }
}

class PayPalPayment extends Payment {
    public function pay($amount): void {
        echo "Thanh toán bằng PayPal: " . $amount . " VND" . "<br>";
    }
}

class MomoPayment extends Payment {
    public function pay($amount): void {
        echo "Thanh toán bằng Momo: " . $amount . " VND" . "<br>";
    }
}