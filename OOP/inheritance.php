<?php

// Dziedziczenie - mechanizm pozwalający klasie dziedziczyć właściwości i metody z innej klasy

// Klasa bazowa (rodzic)
class Animal {
    protected $name;
    protected $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function eat() {
        echo $this->name . " je pokarm.\n";
    }

    public function sleep() {
        echo $this->name . " śpi.\n";
    }

    public function getName() {
        return $this->name;
    }

    public function getAge() {
        return $this->age;
    }
}

// Klasa dziedzicząca (potomek) - rozszerza funkcjonalność klasy bazowej
class Dog extends Animal {
    private $breed;

    public function __construct($name, $age, $breed) {
        parent::__construct($name, $age); // Wywołanie konstruktora rodzica
        $this->breed = $breed;
    }

    // Nadpisanie metody rodzica (overriding)
    public function eat() {
        echo $this->name . " (pies rasy " . $this->breed . ") je karmę dla psów.\n";
    }

    // Nowa metoda specyficzna dla psa
    public function bark() {
        echo $this->name . " szczeka: Hau Hau!\n";
    }

    public function getBreed() {
        return $this->breed;
    }
}

// Kolejna klasa dziedzicząca
class Cat extends Animal {
    private $color;

    public function __construct($name, $age, $color) {
        parent::__construct($name, $age);
        $this->color = $color;
    }

    // Nadpisanie metody
    public function eat() {
        echo $this->name . " (" . $this->color . " kot) je karmę dla kotów.\n";
    }

    // Nowa metoda specyficzna dla kota
    public function meow() {
        echo $this->name . " miauczy: Miau!\n";
    }

    public function getColor() {
        return $this->color;
    }
}

// Wielopoziomowe dziedziczenie
class GermanShepherd extends Dog {
    public function __construct($name, $age) {
        parent::__construct($name, $age, "Owczarek Niemiecki");
    }

    // Metoda specyficzna dla rasy
    public function guard() {
        echo $this->name . " strzeże domu.\n";
    }
}

// Przykład użycia dziedziczenia
echo "=== Dziedziczenie ===\n";

$dog = new Dog("Burek", 3, "Labrador");
$dog->eat();      // Metoda odziedziczona i nadpisana
$dog->sleep();    // Metoda odziedziczona
$dog->bark();     // Metoda własna

$cat = new Cat("Mruczek", 2, "szary");
$cat->eat();
$cat->sleep();
$cat->meow();

$germanShepherd = new GermanShepherd("Rex", 4);
$germanShepherd->eat();    // Dziedziczy z Dog, która dziedziczy z Animal
$germanShepherd->bark();   // Dziedziczy z Dog
$germanShepherd->guard();  // Własna metoda

echo "\nInformacje o zwierzętach:\n";
echo "Pies: " . $dog->getName() . ", wiek: " . $dog->getAge() . ", rasa: " . $dog->getBreed() . "\n";
echo "Kot: " . $cat->getName() . ", wiek: " . $cat->getAge() . ", kolor: " . $cat->getColor() . "\n";
echo "Owczarek: " . $germanShepherd->getName() . ", wiek: " . $germanShepherd->getAge() . ", rasa: " . $germanShepherd->getBreed() . "\n";

?>