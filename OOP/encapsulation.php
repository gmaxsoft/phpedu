<?php

// Enkapsulacja - ukrywanie wewnętrznej implementacji i kontrola dostępu do danych

// Zły przykład - wszystkie właściwości publiczne, brak kontroli dostępu
class BadBankAccount {
    public $balance = 0;
    public $accountNumber;
    public $ownerName;

    public function __construct($accountNumber, $ownerName) {
        $this->accountNumber = $accountNumber;
        $this->ownerName = $ownerName;
    }

    public function deposit($amount) {
        $this->balance += $amount;
    }

    public function withdraw($amount) {
        $this->balance -= $amount;
    }
}

// Dobry przykład - enkapsulacja z kontrolą dostępu
class BankAccount {
    private $balance = 0;        // Prywatne - dostępne tylko wewnątrz klasy
    private $accountNumber;
    private $ownerName;
    private $accountType = 'checking';

    public function __construct($accountNumber, $ownerName) {
        $this->accountNumber = $accountNumber;
        $this->ownerName = $ownerName;
    }

    // Publiczne gettery - bezpieczny dostęp do danych prywatnych
    public function getBalance() {
        return $this->balance;
    }

    public function getAccountNumber() {
        return $this->accountNumber;
    }

    public function getOwnerName() {
        return $this->ownerName;
    }

    // Publiczne metody z walidacją
    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            echo "Wpłacono: $amount. Nowe saldo: {$this->balance}\n";
        } else {
            echo "Kwota wpłaty musi być dodatnia!\n";
        }
    }

    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->balance) {
            $this->balance -= $amount;
            echo "Wypłacono: $amount. Nowe saldo: {$this->balance}\n";
        } elseif ($amount <= 0) {
            echo "Kwota wypłaty musi być dodatnia!\n";
        } else {
            echo "Niewystarczające środki!\n";
        }
    }

    // Protected - dostępne w klasie i klasach dziedziczących
    protected function calculateInterest() {
        return $this->balance * 0.05; // 5% rocznie
    }

    // Metoda publiczna używająca protected
    public function getInterestEstimate() {
        return $this->calculateInterest();
    }
}

// Przykład użycia
echo "=== Zły przykład ===\n";
$badAccount = new BadBankAccount('123456', 'Jan Kowalski');
$badAccount->deposit(1000);
$badAccount->withdraw(200);
echo "Saldo złego konta: " . $badAccount->balance . "\n";

// Problem: możemy bezpośrednio zmienić saldo bez kontroli
$badAccount->balance = -500; // To nie powinno być możliwe!
echo "Saldo po zmianie z zewnątrz: " . $badAccount->balance . "\n";

echo "\n=== Dobry przykład ===\n";
$account = new BankAccount('123456', 'Jan Kowalski');
$account->deposit(1000);
$account->withdraw(200);
$account->withdraw(2000); // Próba wypłaty więcej niż saldo
echo "Saldo: " . $account->getBalance() . "\n";
echo "Szacowane odsetki: " . $account->getInterestEstimate() . "\n";

// Próba bezpośredniego dostępu do prywatnych właściwości - błąd
// echo $account->balance; // Fatal error: Cannot access private property

?>