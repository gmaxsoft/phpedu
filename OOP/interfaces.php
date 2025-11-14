<?php

// Interfejsy - kontrakty definiujące jakie metody klasa musi zaimplementować

// Przykład 1: Prosty interfejs
interface Logger {
    public function log($message);
    public function getLogLevel();
}

// Przykład 2: Interfejs z wieloma metodami
interface DatabaseConnection {
    public function connect();
    public function disconnect();
    public function query($sql);
    public function getLastInsertId();
}

// Przykład 3: Wielokrotne interfejsy
interface FileReadable {
    public function read($filename);
}

interface FileWritable {
    public function write($filename, $content);
}

// Klasy implementujące interfejsy

class FileLogger implements Logger {
    private $logLevel;
    private $logFile;

    public function __construct($logFile = 'app.log', $logLevel = 'INFO') {
        $this->logFile = $logFile;
        $this->logLevel = $logLevel;
    }

    public function log($message) {
        $timestamp = date('Y-m-d H:i:s');
        $entry = "[$timestamp] [$this->logLevel] $message\n";
        file_put_contents($this->logFile, $entry, FILE_APPEND);
        echo "Zapisano do pliku: $entry";
    }

    public function getLogLevel() {
        return $this->logLevel;
    }
}

class DatabaseLogger implements Logger {
    private $logLevel;
    private $pdo;

    public function __construct($logLevel = 'INFO') {
        $this->logLevel = $logLevel;
        // W rzeczywistości tutaj byłoby połączenie z bazą danych
        $this->pdo = null;
    }

    public function log($message) {
        $timestamp = date('Y-m-d H:i:s');
        // W rzeczywistości: INSERT INTO logs ...
        echo "[$timestamp] [$this->logLevel] Zapisano do bazy danych: $message\n";
    }

    public function getLogLevel() {
        return $this->logLevel;
    }
}

class MySQLConnection implements DatabaseConnection {
    private $pdo;
    private $host;
    private $database;

    public function __construct($host, $database) {
        $this->host = $host;
        $this->database = $database;
    }

    public function connect() {
        try {
            $this->pdo = new PDO("mysql:host={$this->host};dbname={$this->database}", 'user', 'password');
            echo "Połączono z bazą danych MySQL\n";
        } catch (PDOException $e) {
            echo "Błąd połączenia: " . $e->getMessage() . "\n";
        }
    }

    public function disconnect() {
        $this->pdo = null;
        echo "Rozłączono z bazą danych MySQL\n";
    }

    public function query($sql) {
        // W rzeczywistości wykonywałoby zapytanie
        echo "Wykonano zapytanie MySQL: $sql\n";
        return [];
    }

    public function getLastInsertId() {
        return rand(1, 1000); // Symulacja
    }
}

class FileManager implements FileReadable, FileWritable {
    public function read($filename) {
        if (file_exists($filename)) {
            return file_get_contents($filename);
        }
        return null;
    }

    public function write($filename, $content) {
        $result = file_put_contents($filename, $content);
        return $result !== false;
    }
}

// Funkcje wykorzystujące interfejsy (polimorfizm)
function writeLog(Logger $logger, $message) {
    $logger->log($message);
}

function executeDatabaseQuery(DatabaseConnection $db, $query) {
    $db->connect();
    $result = $db->query($query);
    $db->disconnect();
    return $result;
}

// Demonstracja użycia interfejsów
echo "=== Użycie interfejsów Logger ===\n";

$fileLogger = new FileLogger('app.log', 'DEBUG');
$databaseLogger = new DatabaseLogger('ERROR');

// Możemy używać różnych loggerów w ten sam sposób
writeLog($fileLogger, "Aplikacja została uruchomiona");
writeLog($databaseLogger, "Wystąpił błąd krytyczny");

echo "\n=== Użycie interfejsu DatabaseConnection ===\n";

$db = new MySQLConnection('localhost', 'myapp');
executeDatabaseQuery($db, "SELECT * FROM users");

echo "\n=== Wielokrotne interfejsy ===\n";

$fileManager = new FileManager();
$fileManager->write('test.txt', 'Hello World!');
$content = $fileManager->read('test.txt');
echo "Przeczytano z pliku: $content\n";

// Type hinting z interfejsami
function processReadableFile(FileReadable $reader, $filename): string {
    return $reader->read($filename);
}

echo processReadableFile($fileManager, 'test.txt');

?>