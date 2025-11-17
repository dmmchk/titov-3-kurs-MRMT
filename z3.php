<?php
class BankAccount {
    public $owner;
    private $balance;

    public function __construct($owner, $initialBalance = 0) {
        $this->owner = $owner;
        $this->balance = $initialBalance;
    }

    // пополнения счета
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
        } else {
            echo "Некорректная сумма для пополнения.";
        }
    }

    // снятия средств
    public function withdraw($amount) {
        if ($amount > $this->balance) {
            echo "Недостаточно средств для снятия.";
        } elseif ($amount <= 0) {
            echo "Некорректная сумма для снятия.";
        } else {
            $this->balance -= $amount;
        }
    }

    // получения текущего баланса
    public function getBalance() {
        return $this->balance;
    }

    // информации о счёте
    public function getInfo() {
        return "Владелец: {$this->owner}, баланс: {$this->balance}";
    }
}

// Пример использования
$account = new BankAccount("Иван", 1000);
$account->deposit(500); // Пополнение
$account->withdraw(200); // Снятие

echo $account->getBalance(); // Вывод информации о счёте
?>