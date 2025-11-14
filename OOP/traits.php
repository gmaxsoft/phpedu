<?php

// Traits - mechanizm pozwalający na wielokrotne dziedziczenie kodu w językach bez tej możliwości

// Trait zawierający funkcjonalność logowania
trait LoggerTrait {
    protected $logs = [];

    public function log($message, $level = 'INFO') {
        $timestamp = date('Y-m-d H:i:s');
        $entry = "[$timestamp] [$level] $message";
        $this->logs[] = $entry;
        echo $entry . "\n";
    }

    public function getLogs() {
        return $this->logs;
    }

    public function clearLogs() {
        $this->logs = [];
    }
}

// Trait zawierający funkcjonalność walidacji
trait ValidationTrait {
    protected $errors = [];

    public function validateEmail($email) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->addError('Nieprawidłowy adres email');
            return false;
        }
        return true;
    }

    public function validateRequired($value, $fieldName) {
        if (empty($value)) {
            $this->addError("Pole $fieldName jest wymagane");
            return false;
        }
        return true;
    }

    public function validateMinLength($value, $minLength, $fieldName) {
        if (strlen($value) < $minLength) {
            $this->addError("Pole $fieldName musi mieć co najmniej $minLength znaków");
            return false;
        }
        return true;
    }

    protected function addError($error) {
        $this->errors[] = $error;
    }

    public function getErrors() {
        return $this->errors;
    }

    public function hasErrors() {
        return !empty($this->errors);
    }

    public function clearErrors() {
        $this->errors = [];
    }
}

// Trait zawierający funkcjonalność serializacji
trait SerializableTrait {
    public function toJson() {
        return json_encode($this, JSON_PRETTY_PRINT);
    }

    public function fromJson($json) {
        $data = json_decode($json, true);
        if ($data) {
            foreach ($data as $key => $value) {
                if (property_exists($this, $key)) {
                    $this->$key = $value;
                }
            }
        }
    }

    public function toArray() {
        return get_object_vars($this);
    }
}

// Klasa używająca pojedynczego trait
class User {
    use LoggerTrait;

    private $id;
    private $name;
    private $email;

    public function __construct($id, $name, $email) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->log("Utworzono nowego użytkownika: $name");
    }

    public function updateEmail($newEmail) {
        $oldEmail = $this->email;
        $this->email = $newEmail;
        $this->log("Zaktualizowano email z $oldEmail na $newEmail");
    }
}

// Klasa używająca wielu traits
class UserService {
    use LoggerTrait, ValidationTrait, SerializableTrait;

    private $users = [];

    public function createUser($name, $email) {
        $this->clearErrors();

        // Walidacja danych
        $this->validateRequired($name, 'imię');
        $this->validateEmail($email);

        if ($this->hasErrors()) {
            $this->log("Błąd walidacji podczas tworzenia użytkownika", "ERROR");
            return false;
        }

        // Sprawdzenie czy email już istnieje
        foreach ($this->users as $user) {
            if ($user->email === $email) {
                $this->addError("Użytkownik z tym adresem email już istnieje");
                $this->log("Próba utworzenia użytkownika z istniejącym emailem: $email", "WARNING");
                return false;
            }
        }

        $id = count($this->users) + 1;
        $user = new User($id, $name, $email);
        $this->users[] = $user;

        $this->log("Utworzono nowego użytkownika: $name ($email)");
        return $user;
    }

    public function getUsers() {
        return $this->users;
    }

    public function findUserByEmail($email) {
        foreach ($this->users as $user) {
            if ($user->email === $email) {
                return $user;
            }
        }
        return null;
    }
}

// Trait z konfliktem nazw metod (rozwiązanie przez aliasing)
trait TraitA {
    public function sharedMethod() {
        return "Metoda z TraitA";
    }
}

trait TraitB {
    public function sharedMethod() {
        return "Metoda z TraitB";
    }
}

class ConflictResolver {
    use TraitA, TraitB {
        TraitA::sharedMethod as methodA;
        TraitB::sharedMethod as methodB;
        TraitB::sharedMethod insteadof TraitA; // Użyj metody z TraitB jako domyślnej
    }
}

// Demonstracja użycia traits
echo "=== Użycie pojedynczego trait ===\n";

$user = new User(1, "Jan Kowalski", "jan@example.com");
$user->updateEmail("jan.kowalski@example.com");

echo "\nLogi użytkownika:\n";
print_r($user->getLogs());

echo "\n=== Użycie wielu traits ===\n";

$userService = new UserService();

// Próba utworzenia użytkownika z błędnymi danymi
$userService->createUser("", "invalid-email");
echo "Błędy walidacji: " . implode(", ", $userService->getErrors()) . "\n";

// Utworzenie prawidłowego użytkownika
$user1 = $userService->createUser("Anna Nowak", "anna@example.com");
$user2 = $userService->createUser("Piotr Wiśniewski", "piotr@example.com");

// Próba utworzenia użytkownika z istniejącym emailem
$userService->createUser("Jan Kowalski", "anna@example.com");

echo "\nUtworzeni użytkownicy:\n";
foreach ($userService->getUsers() as $u) {
    echo "- " . $u->name . " (" . $u->email . ")\n";
}

echo "\nSerializacja UserService do JSON:\n";
echo $userService->toJson() . "\n";

echo "\n=== Rozwiązywanie konfliktów w traits ===\n";

$resolver = new ConflictResolver();
echo $resolver->sharedMethod() . "\n"; // Metoda z TraitB
echo $resolver->methodA() . "\n";      // Metoda z TraitA
echo $resolver->methodB() . "\n";      // Metoda z TraitB

?>