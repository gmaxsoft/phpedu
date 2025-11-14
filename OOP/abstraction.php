<?php

// Abstrakcja - ukrywanie złożoności implementacji i pokazywanie tylko istotnych cech

// Bez abstrakcji - wszystko publiczne i widoczne
class BadCar {
    public $engineRunning = false;
    public $fuelLevel = 100;
    public $temperature = 20;

    public function startEngine() {
        $this->engineRunning = true;
        echo "Silnik uruchomiony\n";
    }

    public function stopEngine() {
        $this->engineRunning = false;
        echo "Silnik zatrzymany\n";
    }

    public function checkFuel() {
        return $this->fuelLevel;
    }

    public function checkTemperature() {
        return $this->temperature;
    }
}

// Z abstrakcją - ukrywanie szczegółów implementacji
abstract class Vehicle {
    protected $engineRunning = false;
    protected $fuelLevel = 100;

    // Abstrakcyjna metoda - musi być zaimplementowana przez klasy dziedziczące
    abstract public function start();
    abstract public function stop();

    // Konkretna metoda - wspólna dla wszystkich pojazdów
    public function getFuelLevel() {
        return $this->fuelLevel;
    }

    // Metoda pomocnicza - prywatna, niewidoczna na zewnątrz
    protected function checkEngine() {
        return $this->engineRunning;
    }
}

class Car extends Vehicle {
    public function start() {
        if (!$this->checkEngine()) {
            $this->engineRunning = true;
            echo "Samochód uruchomiony\n";
        }
    }

    public function stop() {
        if ($this->checkEngine()) {
            $this->engineRunning = false;
            echo "Samochód zatrzymany\n";
        }
    }

    // Dodatkowa metoda specyficzna dla samochodu
    public function drive() {
        if ($this->checkEngine()) {
            echo "Jadę samochodem\n";
            $this->fuelLevel -= 10;
        } else {
            echo "Najpierw uruchom silnik!\n";
        }
    }
}

class Motorcycle extends Vehicle {
    public function start() {
        if (!$this->checkEngine()) {
            $this->engineRunning = true;
            echo "Motocykl uruchomiony\n";
        }
    }

    public function stop() {
        if ($this->checkEngine()) {
            $this->engineRunning = false;
            echo "Motocykl zatrzymany\n";
        }
    }

    public function ride() {
        if ($this->checkEngine()) {
            echo "Jadę motocyklem\n";
            $this->fuelLevel -= 5;
        } else {
            echo "Najpierw uruchom silnik!\n";
        }
    }
}

// Użycie abstrakcji
$car = new Car();
$car->start();
$car->drive();
echo "Poziom paliwa: " . $car->getFuelLevel() . "%\n";
$car->stop();

$motorcycle = new Motorcycle();
$motorcycle->start();
$motorcycle->ride();
echo "Poziom paliwa: " . $motorcycle->getFuelLevel() . "%\n";
$motorcycle->stop();

?>