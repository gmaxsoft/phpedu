<?php

/**
 * LISKOV SUBSTITUTION PRINCIPLE (LSP)
 * Obiekty klasy bazowej powinny być zastępowalne obiektami klas pochodnych
 * bez zmiany poprawności programu
 */

echo "=== ZŁY PRZYKŁAD - Naruszenie LSP ===\n";

// Zła implementacja - klasa potomna zmienia zachowanie w nieoczekiwany sposób
class BadRectangle {
    protected $width;
    protected $height;

    public function setWidth($width) {
        $this->width = $width;
    }

    public function setHeight($height) {
        $this->height = $height;
    }

    public function getWidth() {
        return $this->width;
    }

    public function getHeight() {
        return $this->height;
    }

    public function calculateArea() {
        return $this->width * $this->height;
    }
}

// Ta klasa łamie LSP - kwadrat nie może być traktowany jako prostokąt
class BadSquare extends BadRectangle {
    public function setWidth($width) {
        $this->width = $width;
        $this->height = $width; // Kwadrat musi mieć równe boki
    }

    public function setHeight($height) {
        $this->height = $height;
        $this->width = $height; // Kwadrat musi mieć równe boki
    }
}

function printArea(BadRectangle $rectangle) {
    $rectangle->setWidth(5);
    $rectangle->setHeight(10);

    echo "Szerokość: " . $rectangle->getWidth() . "\n";
    echo "Wysokość: " . $rectangle->getHeight() . "\n";
    echo "Powierzchnia: " . $rectangle->calculateArea() . "\n";
}

echo "Dla prostokąta:\n";
$rectangle = new BadRectangle();
printArea($rectangle);

echo "\nDla kwadratu (zachowanie nieoczekiwane!):\n";
$square = new BadSquare();
printArea($square); // Nieoczekiwane zachowanie!

echo "\n=== DOBRY PRZYKŁAD - Przestrzeganie LSP ===\n";

// Dobra implementacja - abstrakcja i odpowiednie modelowanie

interface LSPShape {
    public function calculateArea();
}

class LSPRectangle implements LSPShape {
    protected $width;
    protected $height;

    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getWidth() {
        return $this->width;
    }

    public function getHeight() {
        return $this->height;
    }

    public function calculateArea() {
        return $this->width * $this->height;
    }
}

class LSPSquare implements LSPShape {
    private $side;

    public function __construct($side) {
        $this->side = $side;
    }

    public function getSide() {
        return $this->side;
    }

    public function calculateArea() {
        return pow($this->side, 2);
    }
}

// Teraz każda klasa implementuje interfejs LSPShape i zachowuje się zgodnie ze swoimi właściwościami
function printShapeArea(LSPShape $shape) {
    echo "Powierzchnia: " . $shape->calculateArea() . "\n";
}

$rectangle = new LSPRectangle(5, 10);
echo "Prostokąt 5x10:\n";
echo "Szerokość: " . $rectangle->getWidth() . "\n";
echo "Wysokość: " . $rectangle->getHeight() . "\n";
printShapeArea($rectangle);

$square = new LSPSquare(5);
echo "\nKwadrat o boku 5:\n";
echo "Bok: " . $square->getSide() . "\n";
printShapeArea($square);

echo "\n=== Kolejny przykład LSP - konto bankowe ===\n";

// Przykład z kontami bankowymi

abstract class BankAccount {
    protected $balance = 0;

    public function getBalance() {
        return $this->balance;
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            return true;
        }
        return false;
    }

    abstract public function withdraw($amount);
}

class CheckingAccount extends BankAccount {
    private $overdraftLimit = 1000;

    public function withdraw($amount) {
        if ($amount > 0 && ($this->balance + $this->overdraftLimit) >= $amount) {
            $this->balance -= $amount;
            return true;
        }
        return false;
    }
}

class SavingsAccount extends BankAccount {
    private $withdrawalLimit = 1000;
    private $monthlyWithdrawals = 0;

    public function withdraw($amount) {
        if ($amount > 0 && $amount <= $this->withdrawalLimit && $this->balance >= $amount) {
            $this->balance -= $amount;
            $this->monthlyWithdrawals += $amount;
            return true;
        }
        return false;
    }

    public function getMonthlyWithdrawals() {
        return $this->monthlyWithdrawals;
    }
}

// Zła implementacja - narusza LSP
class BadFixedDepositAccount extends BankAccount {
    public function withdraw($amount) {
        // Konto terminowe nie pozwala na wypłaty!
        throw new Exception("Nie można wypłacić środków z konta terminowego!");
    }
}

// Dobra implementacja
interface WithdrawableAccount {
    public function withdraw($amount);
}

interface DepositableAccount {
    public function deposit($amount);
}

class FixedDepositAccount implements DepositableAccount {
    private $balance = 0;
    private $interestRate;

    public function __construct($initialDeposit, $interestRate) {
        $this->balance = $initialDeposit;
        $this->interestRate = $interestRate;
    }

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            return true;
        }
        return false;
    }

    public function getBalance() {
        return $this->balance;
    }

    public function calculateInterest() {
        return $this->balance * $this->interestRate;
    }
}

class RegularCheckingAccount implements WithdrawableAccount, DepositableAccount {
    private $balance = 0;

    public function deposit($amount) {
        if ($amount > 0) {
            $this->balance += $amount;
            return true;
        }
        return false;
    }

    public function withdraw($amount) {
        if ($amount > 0 && $this->balance >= $amount) {
            $this->balance -= $amount;
            return true;
        }
        return false;
    }

    public function getBalance() {
        return $this->balance;
    }
}

// Funkcje używające interfejsów
function makeDeposit(DepositableAccount $account, $amount) {
    return $account->deposit($amount);
}

function makeWithdrawal(WithdrawableAccount $account, $amount) {
    return $account->withdraw($amount);
}

// Demonstracja
$checking = new RegularCheckingAccount();
$fixed = new FixedDepositAccount(10000, 0.05);

echo "Konto rozliczeniowe:\n";
makeDeposit($checking, 5000);
makeWithdrawal($checking, 2000);
echo "Saldo: " . $checking->getBalance() . "\n";

echo "\nKonto terminowe:\n";
makeDeposit($fixed, 5000);
echo "Saldo: " . $fixed->getBalance() . "\n";
echo "Odsetki roczne: " . $fixed->calculateInterest() . "\n";
// makeWithdrawal($fixed, 1000); // To by było błędem - FixedDepositAccount nie implementuje WithdrawableAccount

echo "\n=== KORZYŚCI Z LSP ===\n";
echo "1. Zapewnia poprawną hierarchię dziedziczenia\n";
echo "2. Umożliwia bezpieczne używanie polimorfizmu\n";
echo "3. Zmniejsza ryzyko błędów przy refaktoryzacji\n";
echo "4. Poprawia czytelność kodu i jego konserwację\n";
echo "5. Ułatwia testowanie - klasy potomne zachowują się zgodnie z oczekiwaniami\n";

?>