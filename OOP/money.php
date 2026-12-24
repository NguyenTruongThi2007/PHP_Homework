<?php
class BankAccount {
    private float $balance = 0;

    public function deposit(float $amount): void {
        if ($amount <= 0) {
            throw new InvalidArgumentException("Amount invalid.");
        }
        $this->balance += $amount;
    }
    public function getBalance(): float {
        return $this->balance;
    }
}
$account = new BankAccount();
$account->deposit(100000000);
echo "Số dư tài khoản: " . $account->getBalance();
?>