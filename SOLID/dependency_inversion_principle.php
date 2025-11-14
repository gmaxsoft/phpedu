<?php

/**
 * DEPENDENCY INVERSION PRINCIPLE (DIP)
 * Moduły wysokiego poziomu nie powinny zależeć od modułów niskiego poziomu.
 * Oba powinny zależeć od abstrakcji.
 * Abstrakcje nie powinny zależeć od szczegółów. Szczegóły powinny zależeć od abstrakcji.
 */

echo "=== ZŁY PRZYKŁAD - Naruszenie DIP ===\n";

// Zła implementacja - wysokie poziomy zależą bezpośrednio od niskich poziomów

class BadMySQLConnection {
    public function connect() {
        echo "Łączenie z MySQL...\n";
        return "MySQL connection";
    }

    public function query($sql) {
        echo "Wykonywanie zapytania MySQL: $sql\n";
        return ["result1", "result2"];
    }
}

class BadUserRepository {
    private $db;

    public function __construct() {
        // Bezpośrednia zależność od konkretnej implementacji
        $this->db = new BadMySQLConnection();
    }

    public function getUsers() {
        $this->db->connect();
        return $this->db->query("SELECT * FROM users");
    }
}

class BadUserService {
    private $repository;

    public function __construct() {
        // Bezpośrednia zależność od konkretnej implementacji
        $this->repository = new BadUserRepository();
    }

    public function getAllUsers() {
        return $this->repository->getUsers();
    }
}

echo "Użycie złej implementacji:\n";
$userService = new BadUserService();
$users = $userService->getAllUsers();
// Zmiana bazy danych wymaga zmian w wielu miejscach!

echo "\n=== DOBRY PRZYKŁAD - Przestrzeganie DIP ===\n";

// Dobra implementacja - zależności od abstrakcji

interface DatabaseConnection {
    public function connect();
    public function query($sql);
}

class MySQLConnection implements DatabaseConnection {
    public function connect() {
        echo "Łączenie z MySQL...\n";
        return "MySQL connection";
    }

    public function query($sql) {
        echo "Wykonywanie zapytania MySQL: $sql\n";
        return ["MySQL result1", "MySQL result2"];
    }
}

class PostgreSQLConnection implements DatabaseConnection {
    public function connect() {
        echo "Łączenie z PostgreSQL...\n";
        return "PostgreSQL connection";
    }

    public function query($sql) {
        echo "Wykonywanie zapytania PostgreSQL: $sql\n";
        return ["PostgreSQL result1", "PostgreSQL result2"];
    }
}

class InMemoryConnection implements DatabaseConnection {
    private $data = [];

    public function connect() {
        echo "Łączenie z pamięcią...\n";
        return "InMemory connection";
    }

    public function query($sql) {
        echo "Symulacja zapytania w pamięci: $sql\n";
        return ["InMemory result1", "InMemory result2"];
    }
}

class UserRepository {
    private $db;

    // Zależność od abstrakcji, nie od konkretnej implementacji
    public function __construct(DatabaseConnection $db) {
        $this->db = $db;
    }

    public function getUsers() {
        $this->db->connect();
        return $this->db->query("SELECT * FROM users");
    }
}

class UserService {
    private $repository;

    // Zależność od abstrakcji
    public function __construct(UserRepository $repository) {
        $this->repository = $repository;
    }

    public function getAllUsers() {
        return $this->repository->getUsers();
    }
}

// Dependency Injection Container / Factory
class DatabaseFactory {
    public static function createMySQL() {
        return new MySQLConnection();
    }

    public static function createPostgreSQL() {
        return new PostgreSQLConnection();
    }

    public static function createInMemory() {
        return new InMemoryConnection();
    }
}

class ServiceFactory {
    public static function createUserService(DatabaseConnection $db = null) {
        if ($db === null) {
            $db = DatabaseFactory::createMySQL(); // Domyślna implementacja
        }

        $repository = new UserRepository($db);
        return new UserService($repository);
    }
}

// Demonstracja dobrej implementacji
echo "Użycie z MySQL:\n";
$userServiceMySQL = ServiceFactory::createUserService(DatabaseFactory::createMySQL());
$usersMySQL = $userServiceMySQL->getAllUsers();

echo "\nUżycie z PostgreSQL:\n";
$userServicePostgreSQL = ServiceFactory::createUserService(DatabaseFactory::createPostgreSQL());
$usersPostgreSQL = $userServicePostgreSQL->getAllUsers();

echo "\nUżycie z pamięcią (dla testów):\n";
$userServiceMemory = ServiceFactory::createUserService(DatabaseFactory::createInMemory());
$usersMemory = $userServiceMemory->getAllUsers();

echo "\nUżycie domyślnej konfiguracji:\n";
$userServiceDefault = ServiceFactory::createUserService(); // Użyje MySQL
$usersDefault = $userServiceDefault->getAllUsers();

echo "\n=== Kolejny przykład DIP - logowanie ===\n";

// Przykład z systemem logowania

interface Logger {
    public function log($message, $level = 'INFO');
}

class FileLogger implements Logger {
    private $filePath;

    public function __construct($filePath = 'app.log') {
        $this->filePath = $filePath;
    }

    public function log($message, $level = 'INFO') {
        $entry = date('Y-m-d H:i:s') . " [$level] $message\n";
        file_put_contents($this->filePath, $entry, FILE_APPEND);
        echo "Zapisano do pliku: $entry";
    }
}

class DatabaseLogger implements Logger {
    private $db;

    public function __construct(DatabaseConnection $db) {
        $this->db = $db;
    }

    public function log($message, $level = 'INFO') {
        $this->db->connect();
        $sql = "INSERT INTO logs (message, level, created_at) VALUES ('$message', '$level', NOW())";
        $this->db->query($sql);
        echo "[$level] Zapisano do bazy danych: $message\n";
    }
}

class ConsoleLogger implements Logger {
    public function log($message, $level = 'INFO') {
        echo "[$level] $message\n";
    }
}

class Application {
    private $logger;

    // Zależność od abstrakcji
    public function __construct(Logger $logger) {
        $this->logger = $logger;
    }

    public function run() {
        $this->logger->log("Aplikacja została uruchomiona");
        $this->logger->log("Przetwarzanie danych...", "DEBUG");
        $this->logger->log("Aplikacja zakończyła działanie");
    }
}

// Demonstracja różnych loggerów
echo "Logowanie do pliku:\n";
$app1 = new Application(new FileLogger());
$app1->run();

echo "\nLogowanie do konsoli:\n";
$app2 = new Application(new ConsoleLogger());
$app2->run();

echo "\nLogowanie do bazy danych:\n";
$app3 = new Application(new DatabaseLogger(DatabaseFactory::createMySQL()));
$app3->run();

echo "\n=== KORZYŚCI Z DIP ===\n";
echo "1. Łatwiejsza zmiana implementacji bez modyfikacji kodu wysokiego poziomu\n";
echo "2. Lepsze testowanie - możliwość wstrzykiwania mocków\n";
echo "3. Zmniejszone sprzężenie między modułami\n";
echo "4. Zwiększona elastyczność i możliwość reużycia kodu\n";
echo "5. Łatwiejsze utrzymanie i rozszerzanie systemu\n";

?>