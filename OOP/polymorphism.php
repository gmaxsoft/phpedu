<?php

// Polimorfizm - możliwość traktowania obiektów różnych klas w jednolity sposób

// Przykład 1: Polimorfizm poprzez dziedziczenie i nadpisywanie metod

abstract class Shape {
    protected $name;

    public function __construct($name) {
        $this->name = $name;
    }

    // Abstrakcyjna metoda - będzie nadpisywana przez klasy potomne
    abstract public function calculateArea();

    public function getName() {
        return $this->name;
    }

    // Wspólna metoda dla wszystkich kształtów
    public function describe() {
        return "Jestem " . $this->name . " o powierzchni " . $this->calculateArea();
    }
}

class Circle extends Shape {
    private $radius;

    public function __construct($radius) {
        parent::__construct("Koło");
        $this->radius = $radius;
    }

    public function calculateArea() {
        return pi() * pow($this->radius, 2);
    }
}

class Rectangle extends Shape {
    private $width;
    private $height;

    public function __construct($width, $height) {
        parent::__construct("Prostokąt");
        $this->width = $width;
        $this->height = $height;
    }

    public function calculateArea() {
        return $this->width * $this->height;
    }
}

class Triangle extends Shape {
    private $base;
    private $height;

    public function __construct($base, $height) {
        parent::__construct("Trójkąt");
        $this->base = $base;
        $this->height = $height;
    }

    public function calculateArea() {
        return 0.5 * $this->base * $this->height;
    }
}

// Funkcja wykorzystująca polimorfizm - może przyjąć dowolny obiekt typu Shape
function printShapeInfo(Shape $shape) {
    echo $shape->describe() . "\n";
}

// Przykład 2: Polimorfizm poprzez interfejsy

interface PaymentMethod {
    public function pay($amount);
    public function getMethodName();
}

class CreditCard implements PaymentMethod {
    private $cardNumber;

    public function __construct($cardNumber) {
        $this->cardNumber = $cardNumber;
    }

    public function pay($amount) {
        echo "Płatność kartą kredytową ****" . substr($this->cardNumber, -4) . ": $amount PLN\n";
    }

    public function getMethodName() {
        return "Karta kredytowa";
    }
}

class PayPal implements PaymentMethod {
    private $email;

    public function __construct($email) {
        $this->email = $email;
    }

    public function pay($amount) {
        echo "Płatność przez PayPal (" . $this->email . "): $amount PLN\n";
    }

    public function getMethodName() {
        return "PayPal";
    }
}

class BankTransfer implements PaymentMethod {
    private $accountNumber;

    public function __construct($accountNumber) {
        $this->accountNumber = $accountNumber;
    }

    public function pay($amount) {
        echo "Przelew bankowy na konto " . $this->accountNumber . ": $amount PLN\n";
    }

    public function getMethodName() {
        return "Przelew bankowy";
    }
}

// Funkcja wykorzystująca polimorfizm przez interfejsy
function processPayment(PaymentMethod $paymentMethod, $amount) {
    echo "Przetwarzanie płatności...\n";
    $paymentMethod->pay($amount);
}

// Demonstracja polimorfizmu
echo "=== Polimorfizm poprzez dziedziczenie ===\n";

$shapes = [
    new Circle(5),
    new Rectangle(4, 6),
    new Triangle(3, 4)
];

// Wszystkie obiekty traktowane jako Shape
foreach ($shapes as $shape) {
    printShapeInfo($shape);
}

echo "\n=== Polimorfizm poprzez interfejsy ===\n";

$paymentMethods = [
    new CreditCard("1234567890123456"),
    new PayPal("user@example.com"),
    new BankTransfer("12 3456 7890 1234 5678 9012 3456")
];

// Wszystkie obiekty traktowane jako PaymentMethod
foreach ($paymentMethods as $method) {
    processPayment($method, 100);
}

?>