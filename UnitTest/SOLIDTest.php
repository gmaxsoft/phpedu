<?php

use PHPUnit\Framework\TestCase;

// Importuj klasy z SOLID
require_once __DIR__ . '/../SOLID/single_responsibility_principle.php';

// Testy dla Single Responsibility Principle
class SOLIDTest extends TestCase {
    // Test dla Single Responsibility Principle
    public function testEmailValidatorValidEmail() {
        $validator = new EmailValidator();
        $this->assertTrue($validator->isValid('test@example.com'));
    }

    public function testEmailValidatorInvalidEmail() {
        $validator = new EmailValidator();
        $this->assertFalse($validator->isValid('invalid-email'));
    }

    public function testTaxCalculator() {
        $calculator = new TaxCalculator(0.20); // 20% podatek
        $this->assertEquals(40, $calculator->calculateTax(200));
        $this->assertEquals(160, $calculator->calculateNetSalary(200));
    }

    public function testEmployeeReportGenerator() {
        $taxCalculator = new TaxCalculator(0.19);
        $reportGenerator = new EmployeeReportGenerator($taxCalculator);

        $employee = new Employee("Jan Kowalski", 5000, "jan@example.com");
        $report = $reportGenerator->generateReport($employee);

        $this->assertEquals("Jan Kowalski", $report['name']);
        $this->assertEquals(5000, $report['salary']);
        $this->assertEquals(950, $report['tax']); // 19% z 5000
        $this->assertEquals(4050, $report['net_salary']);
    }

    // Test dla Open Closed Principle
    public function testShapeAreaCalculation() {
        require_once __DIR__ . '/../SOLID/open_closed_principle.php';

        $calculator = new GoodAreaCalculator();
        $shapes = [
            new Circle(5),      // π * 25 ≈ 78.54
            new Rectangle(4, 6), // 24
            new Square(5)       // 25
        ];

        $totalArea = $calculator->calculateArea($shapes);
        $this->assertGreaterThan(127, $totalArea); // 78.54 + 24 + 25 = 127.54
    }

    // Test dla Liskov Substitution Principle
    public function testShapeInterface() {
        require_once __DIR__ . '/../SOLID/liskov_substitution_principle.php';

        $rectangle = new Rectangle(5, 10);
        $square = new Square(5);

        // Oba obiekty implementują Shape
        $this->assertIsFloat($rectangle->calculateArea());
        $this->assertIsFloat($square->calculateArea());

        $this->assertEquals(50, $rectangle->calculateArea()); // 5 * 10
        $this->assertEquals(25, $square->calculateArea());    // 5 * 5
    }

    // Test dla Interface Segregation Principle
    public function testWorkerInterfaces() {
        require_once __DIR__ . '/../SOLID/interface_segregation_principle.php';

        $developer = new Developer();
        $designer = new UIDesigner();

        // Test pojedynczych interfejsów
        $this->assertInstanceOf(Workable::class, $developer);
        $this->assertInstanceOf(Eatable::class, $developer);
        $this->assertInstanceOf(Sleepable::class, $developer);
        $this->assertInstanceOf(Coder::class, $developer);

        $this->assertInstanceOf(Workable::class, $designer);
        $this->assertInstanceOf(Eatable::class, $designer);
        $this->assertInstanceOf(Sleepable::class, $designer);
        $this->assertInstanceOf(Designer::class, $designer);

        // Test, że developer nie implementuje Designer
        $this->assertNotInstanceOf(Designer::class, $developer);
        $this->assertNotInstanceOf(Coder::class, $designer);
    }

    // Test dla Dependency Inversion Principle
    public function testDatabaseConnectionInterface() {
        require_once __DIR__ . '/../SOLID/dependency_inversion_principle.php';

        $mysql = new MySQLConnection();
        $postgres = new PostgreSQLConnection();

        // Oba implementują DatabaseConnection
        $this->assertInstanceOf(DatabaseConnection::class, $mysql);
        $this->assertInstanceOf(DatabaseConnection::class, $postgres);

        // Test wstrzykiwania zależności
        $repo1 = new UserRepository($mysql);
        $repo2 = new UserRepository($postgres);

        $this->assertInstanceOf(UserRepository::class, $repo1);
        $this->assertInstanceOf(UserRepository::class, $repo2);
    }

    public function testLoggerInterface() {
        require_once __DIR__ . '/../SOLID/dependency_inversion_principle.php';

        $fileLogger = new FileLogger();
        $consoleLogger = new ConsoleLogger();

        // Oba implementują Logger
        $this->assertInstanceOf(Logger::class, $fileLogger);
        $this->assertInstanceOf(Logger::class, $consoleLogger);

        // Test wstrzykiwania zależności w Application
        $app1 = new Application($fileLogger);
        $app2 = new Application($consoleLogger);

        $this->assertInstanceOf(Application::class, $app1);
        $this->assertInstanceOf(Application::class, $app2);
    }
}