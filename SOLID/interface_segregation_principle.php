<?php

/**
 * INTERFACE SEGREGATION PRINCIPLE (ISP)
 * Klienci nie powinni być zmuszani do zależności od interfejsów, których nie używają
 */

echo "=== ZŁY PRZYKŁAD - Naruszenie ISP ===\n";

// Zła implementacja - jeden duży interfejs
interface BadWorker {
    public function work();
    public function eat();
    public function sleep();
    public function code();
    public function design();
    public function test();
    public function manage();
}

// Klasy implementujące interfejs, ale nie używające wszystkich metod
class BadDeveloper implements BadWorker {
    public function work() {
        echo "Programista pracuje\n";
    }

    public function eat() {
        echo "Programista je\n";
    }

    public function sleep() {
        echo "Programista śpi\n";
    }

    public function code() {
        echo "Programista koduje\n";
    }

    public function design() {
        // Programista nie projektuje, ale musi zaimplementować metodę
        throw new Exception("Programista nie projektuje!");
    }

    public function test() {
        // Programista nie testuje, ale musi zaimplementować metodę
        throw new Exception("Programista nie testuje!");
    }

    public function manage() {
        // Programista nie zarządza, ale musi zaimplementować metodę
        throw new Exception("Programista nie zarządza!");
    }
}

class BadDesigner implements BadWorker {
    public function work() {
        echo "Projektant pracuje\n";
    }

    public function eat() {
        echo "Projektant je\n";
    }

    public function sleep() {
        echo "Projektant śpi\n";
    }

    public function code() {
        // Projektant nie koduje, ale musi zaimplementować metodę
        throw new Exception("Projektant nie koduje!");
    }

    public function design() {
        echo "Projektant projektuje\n";
    }

    public function test() {
        // Projektant nie testuje, ale musi zaimplementować metodę
        throw new Exception("Projektant nie testuje!");
    }

    public function manage() {
        // Projektant nie zarządza, ale musi zaimplementować metodę
        throw new Exception("Projektant nie zarządza!");
    }
}

echo "Użycie złej implementacji:\n";
try {
    $developer = new BadDeveloper();
    $developer->code();
    $developer->design(); // To wywoła wyjątek!
} catch (Exception $e) {
    echo "Błąd: " . $e->getMessage() . "\n";
}

echo "\n=== DOBRY PRZYKŁAD - Przestrzeganie ISP ===\n";

// Dobra implementacja - segregacja interfejsów

interface Workable {
    public function work();
}

interface Eatable {
    public function eat();
}

interface Sleepable {
    public function sleep();
}

interface Coder {
    public function code();
}

interface Designer {
    public function design();
}

interface Tester {
    public function test();
}

interface Manager {
    public function manage();
}

// Klasy implementują tylko potrzebne interfejsy
class Developer implements Workable, Eatable, Sleepable, Coder {
    public function work() {
        echo "Programista pracuje\n";
    }

    public function eat() {
        echo "Programista je\n";
    }

    public function sleep() {
        echo "Programista śpi\n";
    }

    public function code() {
        echo "Programista koduje\n";
    }
}

class UIDesigner implements Workable, Eatable, Sleepable, Designer {
    public function work() {
        echo "Projektant UI pracuje\n";
    }

    public function eat() {
        echo "Projektant UI je\n";
    }

    public function sleep() {
        echo "Projektant UI śpi\n";
    }

    public function design() {
        echo "Projektant UI projektuje interfejsy\n";
    }
}

class QATester implements Workable, Eatable, Sleepable, Tester {
    public function work() {
        echo "Tester QA pracuje\n";
    }

    public function eat() {
        echo "Tester QA je\n";
    }

    public function sleep() {
        echo "Tester QA śpi\n";
    }

    public function test() {
        echo "Tester QA testuje oprogramowanie\n";
    }
}

class ProjectManager implements Workable, Eatable, Sleepable, Manager {
    public function work() {
        echo "Manager projektu pracuje\n";
    }

    public function eat() {
        echo "Manager projektu je\n";
    }

    public function sleep() {
        echo "Manager projektu śpi\n";
    }

    public function manage() {
        echo "Manager projektu zarządza zespołem\n";
    }
}

// Klasa uniwersalna - implementuje wiele interfejsów
class FullStackDeveloper implements Workable, Eatable, Sleepable, Coder, Designer, Tester {
    public function work() {
        echo "Full-stack developer pracuje\n";
    }

    public function eat() {
        echo "Full-stack developer je\n";
    }

    public function sleep() {
        echo "Full-stack developer śpi\n";
    }

    public function code() {
        echo "Full-stack developer koduje\n";
    }

    public function design() {
        echo "Full-stack developer projektuje\n";
    }

    public function test() {
        echo "Full-stack developer testuje\n";
    }
}

// Funkcje pracujące z konkretnymi interfejsami
function makeWork(Workable $worker) {
    $worker->work();
}

function feed(Eatable $eater) {
    $eater->eat();
}

function letSleep(Sleepable $sleeper) {
    $sleeper->sleep();
}

function assignCoding(Coder $coder) {
    $coder->code();
}

function assignDesign(Designer $designer) {
    $designer->design();
}

function assignTesting(Tester $tester) {
    $tester->test();
}

function assignManagement(Manager $manager) {
    $manager->manage();
}

// Demonstracja dobrej implementacji
$developer = new Developer();
$designer = new UIDesigner();
$tester = new QATester();
$manager = new ProjectManager();
$fullstack = new FullStackDeveloper();

echo "Codzienne czynności zespołu:\n";
$team = [$developer, $designer, $tester, $manager, $fullstack];

foreach ($team as $member) {
    makeWork($member);
    feed($member);
    letSleep($member);
    echo "\n";
}

echo "Specyficzne zadania:\n";
assignCoding($developer);
assignCoding($fullstack);

assignDesign($designer);
assignDesign($fullstack);

assignTesting($tester);
assignTesting($fullstack);

assignManagement($manager);

echo "\n=== KORZYŚCI Z ISP ===\n";
echo "1. Mniejsze interfejsy są łatwiejsze do zrozumienia i implementacji\n";
echo "2. Klasy nie są zmuszane do implementacji nieużywanych metod\n";
echo "3. Zmniejszone sprzężenie między klasami\n";
echo "4. Łatwiejsze testowanie i utrzymanie kodu\n";
echo "5. Zwiększona elastyczność i możliwość reużycia kodu\n";

?>