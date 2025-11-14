<?php

// Klasy abstrakcyjne - klasy, które nie mogą być instancjonowane bezpośrednio i mogą zawierać metody abstrakcyjne

abstract class Employee {
    protected $name;
    protected $id;
    protected $baseSalary;

    public function __construct($name, $id, $baseSalary) {
        $this->name = $name;
        $this->id = $id;
        $this->baseSalary = $baseSalary;
    }

    // Zwykła metoda - może być używana przez klasy potomne
    public function getName() {
        return $this->name;
    }

    public function getId() {
        return $this->id;
    }

    // Metoda abstrakcyjna - musi być zaimplementowana przez wszystkie klasy potomne
    abstract public function calculateSalary();

    // Metoda abstrakcyjna - musi być zaimplementowana
    abstract public function getJobTitle();

    // Metoda z implementacją domyślną
    public function introduce() {
        return "Cześć, jestem " . $this->name . ", " . $this->getJobTitle();
    }
}

// Klasa dziedzicząca implementująca metody abstrakcyjne
class Developer extends Employee {
    private $programmingLanguage;
    private $experienceYears;

    public function __construct($name, $id, $baseSalary, $programmingLanguage, $experienceYears) {
        parent::__construct($name, $id, $baseSalary);
        $this->programmingLanguage = $programmingLanguage;
        $this->experienceYears = $experienceYears;
    }

    public function calculateSalary() {
        // Premia za doświadczenie
        $experienceBonus = $this->experienceYears * 500;
        return $this->baseSalary + $experienceBonus;
    }

    public function getJobTitle() {
        return "Programista " . $this->programmingLanguage;
    }

    // Dodatkowa metoda specyficzna dla programisty
    public function code() {
        echo $this->name . " programuje w " . $this->programmingLanguage . "\n";
    }
}

class Manager extends Employee {
    private $teamSize;
    private $department;

    public function __construct($name, $id, $baseSalary, $teamSize, $department) {
        parent::__construct($name, $id, $baseSalary);
        $this->teamSize = $teamSize;
        $this->department = $department;
    }

    public function calculateSalary() {
        // Premia za zarządzanie zespołem
        $teamBonus = $this->teamSize * 1000;
        return $this->baseSalary + $teamBonus;
    }

    public function getJobTitle() {
        return "Manager działu " . $this->department;
    }

    // Dodatkowa metoda specyficzna dla managera
    public function manage() {
        echo $this->name . " zarządza zespołem składającym się z " . $this->teamSize . " osób\n";
    }
}

class Intern extends Employee {
    private $university;
    private $internshipMonths;

    public function __construct($name, $id, $baseSalary, $university, $internshipMonths) {
        parent::__construct($name, $id, $baseSalary);
        $this->university = $university;
        $this->internshipMonths = $internshipMonths;
    }

    public function calculateSalary() {
        // Stażysta ma niższą pensję bazową
        return $this->baseSalary * 0.5;
    }

    public function getJobTitle() {
        return "Stażysta z " . $this->university;
    }

    public function learn() {
        echo $this->name . " uczy się i zdobywa doświadczenie\n";
    }
}

// Funkcja wykorzystująca polimorfizm z klasami abstrakcyjnymi
function processPayroll(Employee $employee) {
    echo "Przetwarzanie wypłaty dla: " . $employee->getName() . "\n";
    echo "Stanowisko: " . $employee->getJobTitle() . "\n";
    echo "Wypłata: " . $employee->calculateSalary() . " PLN\n";
    echo "Przedstawienie: " . $employee->introduce() . "\n\n";
}

// Demonstracja klas abstrakcyjnych
echo "=== Klasy abstrakcyjne - pracownicy ===\n";

$developer = new Developer("Jan Kowalski", "DEV001", 8000, "PHP", 5);
$manager = new Manager("Anna Nowak", "MGR001", 10000, 8, "IT");
$intern = new Intern("Piotr Wiśniewski", "INT001", 2000, "Politechnika Warszawska", 3);

// Nie możemy stworzyć instancji klasy abstrakcyjnej
// $employee = new Employee("Test", "TEST", 5000); // Fatal error!

// Wykorzystanie polimorfizmu
$employees = [$developer, $manager, $intern];

foreach ($employees as $employee) {
    processPayroll($employee);
}

// Wykorzystanie metod specyficznych dla każdej klasy
$developer->code();
$manager->manage();
$intern->learn();

?>