<?php

// Klasa definiuje strukturę obiektu
class Car {
    // Własności (properties) - zmienne należące do klasy
    public $brand;
    public $model;
    public $year;

    // Metoda (method) - funkcja należącą do klasy
    public function getFullName() {
        return $this->brand . ' ' . $this->model . ' (' . $this->year . ')';
    }

    // Metoda do ustawiania własności
    public function setDetails($brand, $model, $year) {
        $this->brand = $brand;
        $this->model = $model;
        $this->year = $year;
    }
}

// Tworzenie obiektów (instancji klasy)
$myCar = new Car();
$myCar->setDetails('Toyota', 'Corolla', 2020);

$anotherCar = new Car();
$anotherCar->brand = 'Honda';
$anotherCar->model = 'Civic';
$anotherCar->year = 2019;

// Użycie obiektów
echo "Mój samochód: " . $myCar->getFullName() . "\n";
echo "Inny samochód: " . $anotherCar->getFullName() . "\n";

// Przykład z konstruktorem
class Person {
    public $name;
    public $age;

    // Konstruktor - metoda wywoływana przy tworzeniu obiektu
    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function introduce() {
        return "Cześć, jestem " . $this->name . " i mam " . $this->age . " lat.";
    }
}

$person = new Person("Jan Kowalski", 30);
echo $person->introduce() . "\n";

?>