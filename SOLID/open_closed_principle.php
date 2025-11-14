<?php

/**
 * OPEN CLOSED PRINCIPLE (OCP)
 * Klasy powinny być otwarte na rozszerzanie, ale zamknięte na modyfikację
 */

echo "=== ZŁY PRZYKŁAD - Naruszenie OCP ===\n";

// Zła implementacja - trzeba modyfikować klasę przy każdej nowej figurze
class BadAreaCalculator {
    public function calculateArea($shapes) {
        $totalArea = 0;

        foreach ($shapes as $shape) {
            if ($shape['type'] === 'circle') {
                $totalArea += pi() * pow($shape['radius'], 2);
            } elseif ($shape['type'] === 'rectangle') {
                $totalArea += $shape['width'] * $shape['height'];
            } elseif ($shape['type'] === 'triangle') {
                $totalArea += 0.5 * $shape['base'] * $shape['height'];
            }
            // Jeśli dodamy nową figurę, musimy modyfikować tę metodę!
        }

        return $totalArea;
    }
}

// Użycie złej implementacji
$shapes = [
    ['type' => 'circle', 'radius' => 5],
    ['type' => 'rectangle', 'width' => 4, 'height' => 6],
    ['type' => 'triangle', 'base' => 3, 'height' => 4]
];

$badCalculator = new BadAreaCalculator();
echo "Całkowita powierzchnia (zły przykład): " . $badCalculator->calculateArea($shapes) . "\n";

echo "\n=== DOBRY PRZYKŁAD - Przestrzeganie OCP ===\n";

// Dobra implementacja - abstrakcja i polimorfizm

interface Shape {
    public function calculateArea();
}

class Circle implements Shape {
    private $radius;

    public function __construct($radius) {
        $this->radius = $radius;
    }

    public function calculateArea() {
        return pi() * pow($this->radius, 2);
    }
}

class Rectangle implements Shape {
    private $width;
    private $height;

    public function __construct($width, $height) {
        $this->width = $width;
        $this->height = $height;
    }

    public function calculateArea() {
        return $this->width * $this->height;
    }
}

class Triangle implements Shape {
    private $base;
    private $height;

    public function __construct($base, $height) {
        $this->base = $base;
        $this->height = $height;
    }

    public function calculateArea() {
        return 0.5 * $this->base * $this->height;
    }
}

// Teraz możemy dodać nową figurę bez modyfikacji kalkulatora
class Square implements Shape {
    private $side;

    public function __construct($side) {
        $this->side = $side;
    }

    public function calculateArea() {
        return pow($this->side, 2);
    }
}

class GoodAreaCalculator {
    public function calculateArea($shapes) {
        $totalArea = 0;

        foreach ($shapes as $shape) {
            // Sprawdzamy czy obiekt implementuje interfejs Shape
            if ($shape instanceof Shape) {
                $totalArea += $shape->calculateArea();
            }
        }

        return $totalArea;
    }

    // Metoda do obliczania powierzchni z filtracją typu
    public function calculateAreaByType($shapes, $type) {
        $filteredShapes = array_filter($shapes, function($shape) use ($type) {
            return $shape instanceof $type;
        });

        return $this->calculateArea($filteredShapes);
    }
}

// Użycie dobrej implementacji
$shapes = [
    new Circle(5),
    new Rectangle(4, 6),
    new Triangle(3, 4),
    new Square(5) // Nowa figura - nie trzeba zmieniać kalkulatora!
];

$goodCalculator = new GoodAreaCalculator();
echo "Całkowita powierzchnia (dobry przykład): " . $goodCalculator->calculateArea($shapes) . "\n";
echo "Powierzchnia samych kwadratów: " . $goodCalculator->calculateAreaByType($shapes, 'Square') . "\n";
echo "Powierzchnia samych trójkątów: " . $goodCalculator->calculateAreaByType($shapes, 'Triangle') . "\n";

echo "\n=== Kolejny przykład OCP - przetwarzanie płatności ===\n";

// Przykład z przetwarzaniem płatności

interface PaymentProcessor {
    public function process($amount);
    public function getProcessorName();
}

class CreditCardProcessor implements PaymentProcessor {
    public function process($amount) {
        echo "Przetwarzanie płatności kartą kredytową: $amount PLN\n";
        return true;
    }

    public function getProcessorName() {
        return "Karta kredytowa";
    }
}

class PayPalProcessor implements PaymentProcessor {
    public function process($amount) {
        echo "Przetwarzanie płatności przez PayPal: $amount PLN\n";
        return true;
    }

    public function getProcessorName() {
        return "PayPal";
    }
}

class BankTransferProcessor implements PaymentProcessor {
    public function process($amount) {
        echo "Przetwarzanie przelewu bankowego: $amount PLN\n";
        return true;
    }

    public function getProcessorName() {
        return "Przelew bankowy";
    }
}

// Dodać nową metodę płatności bez zmiany klasy zamówienia
class CryptoProcessor implements PaymentProcessor {
    public function process($amount) {
        echo "Przetwarzanie płatności kryptowalutą: $amount PLN\n";
        return true;
    }

    public function getProcessorName() {
        return "Kryptowaluta";
    }
}

class Order {
    private $items = [];
    private $paymentProcessor;

    public function __construct(PaymentProcessor $paymentProcessor) {
        $this->paymentProcessor = $paymentProcessor;
    }

    public function addItem($name, $price) {
        $this->items[] = ['name' => $name, 'price' => $price];
    }

    public function getTotal() {
        return array_sum(array_column($this->items, 'price'));
    }

    public function checkout() {
        $total = $this->getTotal();
        echo "Zamówienie o wartości: $total PLN\n";

        if ($this->paymentProcessor->process($total)) {
            echo "Zamówienie zostało opłacone przez: " . $this->paymentProcessor->getProcessorName() . "\n";
            return true;
        }

        return false;
    }
}

// Demonstracja
$order1 = new Order(new CreditCardProcessor());
$order1->addItem("Laptop", 3000);
$order1->addItem("Myszka", 50);
$order1->checkout();

$order2 = new Order(new PayPalProcessor());
$order2->addItem("Książka", 30);
$order2->checkout();

$order3 = new Order(new CryptoProcessor()); // Nowa metoda bez zmiany klasy Order!
$order3->addItem("Smartfon", 1500);
$order3->checkout();

echo "\n=== KORZYŚCI Z OCP ===\n";
echo "1. Łatwiejsze dodawanie nowych funkcjonalności bez ryzyka zepsucia istniejącego kodu\n";
echo "2. Zmniejszone ryzyko błędów podczas modyfikacji\n";
echo "3. Lepsza enkapsulacja - szczegóły implementacji są ukryte\n";
echo "4. Łatwiejsze testowanie - nowe klasy można testować niezależnie\n";
echo "5. Kod jest bardziej elastyczny i skalowalny\n";

?>