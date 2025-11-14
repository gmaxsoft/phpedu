# Projekt Edukacyjny: OOP i SOLID w PHP

Ten projekt zawiera kompleksowe przykłady programowania obiektowego (OOP) oraz zasad SOLID w języku PHP.

## Struktura projektu

```
/
├── OOP/                           # Przykłady Object-Oriented Programming
│   ├── classes_and_objects.php    # Klasy i obiekty
│   ├── abstraction.php           # Abstrakcja
│   ├── encapsulation.php         # Enkapsulacja
│   ├── inheritance.php           # Dziedziczenie
│   ├── polymorphism.php          # Polimorfizm
│   ├── interfaces.php            # Interfejsy
│   ├── abstract_classes.php      # Klasy abstrakcyjne
│   └── traits.php                # Traits
├── SOLID/                         # Przykłady zasad SOLID
│   ├── single_responsibility_principle.php    # SRP - Pojedyncza odpowiedzialność
│   ├── open_closed_principle.php              # OCP - Otwarte-zamknięte
│   ├── liskov_substitution_principle.php      # LSP - Podstawienie Liskov
│   ├── interface_segregation_principle.php    # ISP - Segregacja interfejsów
│   └── dependency_inversion_principle.php     # DIP - Odwrócenie zależności
├── UnitTest/                      # Testy jednostkowe
│   ├── CalculatorTest.php         # Testy kalkulatora
│   └── SOLIDTest.php             # Testy zasad SOLID
├── vendor/                        # Zależności Composer
├── composer.json                  # Konfiguracja Composer
├── phpunit.xml                   # Konfiguracja PHPUnit
└── README.md                     # Ten plik
```

## Wymagania

- PHP >= 8.0
- Composer
- XAMPP (Apache + MySQL) lub inny serwer WWW

## Instalacja

1. Zainstaluj zależności:
```bash
composer install
```

2. Uruchom serwer WWW (XAMPP) lub użyj wbudowanego serwera PHP:
```bash
php -S localhost:8000
```

## Uruchamianie przykładów

Każdy plik `.php` można uruchomić bezpośrednio w przeglądarce lub przez CLI:

```bash
php OOP/classes_and_objects.php
php SOLID/single_responsibility_principle.php
```

## Uruchamianie testów

Uruchom wszystkie testy jednostkowe:

```bash
./vendor/bin/phpunit
```

Uruchom konkretny test:

```bash
./vendor/bin/phpunit UnitTest/CalculatorTest.php
```

Uruchom testy z pokryciem kodu:

```bash
./vendor/bin/phpunit --coverage-html coverage
```

## Opis przykładów

### OOP (Programowanie Obiektowe)

1. **Classes and Objects** - Podstawy tworzenia klas i obiektów
2. **Abstraction** - Ukrywanie złożoności implementacji
3. **Encapsulation** - Kontrola dostępu do danych
4. **Inheritance** - Dziedziczenie właściwości i metod
5. **Polymorphism** - Wiele form tego samego interfejsu
6. **Interfaces** - Kontrakty definiujące zachowanie
7. **Abstract Classes** - Klasy nieinstancjonowalne z metodami abstrakcyjnymi
8. **Traits** - Mechanizm wielokrotnego dziedziczenia kodu

### SOLID

1. **Single Responsibility Principle (SRP)**
   - Klasa powinna mieć tylko jedną odpowiedzialność
   - Przykład: Podział odpowiedzialności między walidację, bazę danych i logikę biznesową

2. **Open-Closed Principle (OCP)**
   - Klasy otwarte na rozszerzanie, zamknięte na modyfikację
   - Przykład: Kalkulator powierzchni rozszerzany o nowe kształty bez zmiany kodu

3. **Liskov Substitution Principle (LSP)**
   - Obiekty klasy bazowej zastępowalne obiektami klas pochodnych
   - Przykład: Kwadrat nie może dziedziczyć po prostokącie w nieprawidłowy sposób

4. **Interface Segregation Principle (ISP)**
   - Klienci nie powinni zależeć od nieużywanych interfejsów
   - Przykład: Segregacja dużego interfejsu Worker na mniejsze, specyficzne interfejsy

5. **Dependency Inversion Principle (DIP)**
   - Zależność od abstrakcji, nie od konkretnych implementacji
   - Przykład: Wstrzykiwanie zależności zamiast bezpośredniego tworzenia obiektów

## Testy jednostkowe

Projekt zawiera przykłady testów jednostkowych używających PHPUnit:

- **CalculatorTest.php** - Testy podstawowych operacji matematycznych
- **SOLIDTest.php** - Testy weryfikujące poprawność implementacji zasad SOLID

## Przydatne komendy

```bash
# Sprawdź wersję PHP
php --version

# Sprawdź zainstalowane pakiety Composer
composer show

# Wygeneruj autoload
composer dump-autoload

# Uruchom testy z szczegółowymi wynikami
./vendor/bin/phpunit --verbose

# Uruchom testy konkretnej klasy
./vendor/bin/phpunit --filter CalculatorTest

# Sprawdź pokrycie kodu
./vendor/bin/phpunit --coverage-text
```

## Nauka i ćwiczenia

1. Przejrzyj każdy przykład i zrozum zasadę
2. Spróbuj zmodyfikować kod i zobaczyć efekty
3. Uruchom testy i upewnij się, że wszystko działa
4. Spróbuj zaimplementować własne przykłady używając tych samych zasad
5. Przeanalizuj różnice między "złym" a "dobrym" kodem w przykładach SOLID

## Materiały dodatkowe

- [PHP Manual - OOP](https://www.php.net/manual/en/language.oop5.php)
- [PHPUnit Documentation](https://phpunit.readthedocs.io/)
- [SOLID Principles](https://en.wikipedia.org/wiki/SOLID)
- [Composer Documentation](https://getcomposer.org/doc/)

## Licencja

Ten projekt jest przeznaczony wyłącznie do celów edukacyjnych.