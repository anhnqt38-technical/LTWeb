<?php

class bankAccount {
    private float $balance = 0.0;

    public function deposit(float $amount): void {
        if ($amount <= 0) {
            throw new Exception("Amount invalid");
        }
        $this->balance += $amount; 

    }

    public function getlay(): float {
        return $this->balance;
    }

}

$napTien = new bankAccount(); // Tạo một đối tượng của lớp bankAccount
$napTien->deposit(100.0);
echo $napTien->getlay();