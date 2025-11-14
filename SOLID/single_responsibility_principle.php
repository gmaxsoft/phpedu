<?php

/**
 * SINGLE RESPONSIBILITY PRINCIPLE (SRP)
 * Klasa powinna mieć tylko jedną odpowiedzialność/powód do zmiany
 */

echo "=== ZŁY PRZYKŁAD - Naruszenie SRP ===\n";

// Zła implementacja - klasa robi za dużo rzeczy
class BadEmployee {
    private $name;
    private $salary;
    private $email;

    public function __construct($name, $salary, $email) {
        $this->name = $name;
        $this->salary = $salary;
        $this->email = $email;
    }

    // Odpowiedzialność 1: Zarządzanie danymi pracownika
    public function getName() {
        return $this->name;
    }

    public function getSalary() {
        return $this->salary;
    }

    // Odpowiedzialność 2: Walidacja danych
    public function validateEmail() {
        return filter_var($this->email, FILTER_VALIDATE_EMAIL);
    }

    // Odpowiedzialność 3: Zapisywanie do bazy danych
    public function saveToDatabase() {
        // Symulacja zapisu do bazy
        echo "Zapisuję pracownika {$this->name} do bazy danych...\n";
        // W rzeczywistości: INSERT INTO employees...
        return true;
    }

    // Odpowiedzialność 4: Wysyłanie emaili
    public function sendWelcomeEmail() {
        if ($this->validateEmail()) {
            echo "Wysyłam email powitalny na {$this->email}\n";
            // W rzeczywistości: mail($this->email, ...)
            return true;
        }
        return false;
    }

    // Odpowiedzialność 5: Obliczanie podatku
    public function calculateTax() {
        return $this->salary * 0.19; // 19% podatku
    }

    // Odpowiedzialność 6: Generowanie raportów
    public function generateReport() {
        return [
            'name' => $this->name,
            'salary' => $this->salary,
            'tax' => $this->calculateTax(),
            'net_salary' => $this->salary - $this->calculateTax()
        ];
    }
}

// Użycie złej implementacji
$badEmployee = new BadEmployee("Jan Kowalski", 5000, "jan@example.com");
$badEmployee->saveToDatabase();
$badEmployee->sendWelcomeEmail();
$report = $badEmployee->generateReport();
echo "Raport: " . json_encode($report, JSON_PRETTY_PRINT) . "\n";

echo "\n=== DOBRY PRZYKŁAD - Przestrzeganie SRP ===\n";

// Dobra implementacja - każda klasa ma jedną odpowiedzialność

// Klasa 1: Reprezentacja danych pracownika
class Employee {
    private $name;
    private $salary;
    private $email;

    public function __construct($name, $salary, $email) {
        $this->name = $name;
        $this->salary = $salary;
        $this->email = $email;
    }

    public function getName() {
        return $this->name;
    }

    public function getSalary() {
        return $this->salary;
    }

    public function getEmail() {
        return $this->email;
    }
}

// Klasa 2: Walidacja danych
class EmailValidator {
    public function isValid($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
}

// Klasa 3: Repozytorium - obsługa bazy danych
class EmployeeRepository {
    private $emailValidator;

    public function __construct(EmailValidator $emailValidator) {
        $this->emailValidator = $emailValidator;
    }

    public function save(Employee $employee) {
        if (!$this->emailValidator->isValid($employee->getEmail())) {
            throw new InvalidArgumentException("Nieprawidłowy adres email");
        }

        echo "Zapisuję pracownika {$employee->getName()} do bazy danych...\n";
        // W rzeczywistości: INSERT INTO employees...
        return true;
    }
}

// Klasa 4: Serwis email
class EmailService {
    private $emailValidator;

    public function __construct(EmailValidator $emailValidator) {
        $this->emailValidator = $emailValidator;
    }

    public function sendWelcomeEmail(Employee $employee) {
        if (!$this->emailValidator->isValid($employee->getEmail())) {
            throw new InvalidArgumentException("Nie można wysłać email - nieprawidłowy adres");
        }

        echo "Wysyłam email powitalny na {$employee->getEmail()}\n";
        // W rzeczywistości: mail($employee->getEmail(), ...)
        return true;
    }
}

// Klasa 5: Kalkulator podatkowy
class TaxCalculator {
    private $taxRate;

    public function __construct($taxRate = 0.19) {
        $this->taxRate = $taxRate;
    }

    public function calculateTax($salary) {
        return $salary * $this->taxRate;
    }

    public function calculateNetSalary($salary) {
        return $salary - $this->calculateTax($salary);
    }
}

// Klasa 6: Generator raportów
class EmployeeReportGenerator {
    private $taxCalculator;

    public function __construct(TaxCalculator $taxCalculator) {
        $this->taxCalculator = $taxCalculator;
    }

    public function generateReport(Employee $employee) {
        $salary = $employee->getSalary();
        $tax = $this->taxCalculator->calculateTax($salary);

        return [
            'name' => $employee->getName(),
            'salary' => $salary,
            'tax' => $tax,
            'net_salary' => $this->taxCalculator->calculateNetSalary($salary)
        ];
    }
}

// Klasa 7: Serwis koordynujący (Facade)
class EmployeeService {
    private $repository;
    private $emailService;
    private $reportGenerator;

    public function __construct(EmployeeRepository $repository, EmailService $emailService, EmployeeReportGenerator $reportGenerator) {
        $this->repository = $repository;
        $this->emailService = $emailService;
        $this->reportGenerator = $reportGenerator;
    }

    public function hireEmployee($name, $salary, $email) {
        $employee = new Employee($name, $salary, $email);

        $this->repository->save($employee);
        $this->emailService->sendWelcomeEmail($employee);

        return $employee;
    }

    public function getEmployeeReport(Employee $employee) {
        return $this->reportGenerator->generateReport($employee);
    }
}

// Użycie dobrej implementacji
$emailValidator = new EmailValidator();
$repository = new EmployeeRepository($emailValidator);
$emailService = new EmailService($emailValidator);
$taxCalculator = new TaxCalculator();
$reportGenerator = new EmployeeReportGenerator($taxCalculator);

$employeeService = new EmployeeService($repository, $emailService, $reportGenerator);

$employee = $employeeService->hireEmployee("Anna Nowak", 6000, "anna@example.com");
$report = $employeeService->getEmployeeReport($employee);

echo "Raport: " . json_encode($report, JSON_PRETTY_PRINT) . "\n";

echo "\n=== KORZYŚCI Z SRP ===\n";
echo "1. Łatwiejsze testowanie - każda klasa ma jedną odpowiedzialność\n";
echo "2. Łatwiejsze utrzymanie - zmiany w jednej odpowiedzialności nie wpływają na inne\n";
echo "3. Lepiej czytelny kod - klasy mają jasno określone cele\n";
echo "4. Łatwiejsze ponowne użycie - klasy można używać niezależnie\n";
echo "5. Mniejsze ryzyko błędów - zmiany w jednej klasie nie psują innych funkcjonalności\n";

?>