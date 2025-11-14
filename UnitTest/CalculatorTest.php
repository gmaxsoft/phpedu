<?php

use PHPUnit\Framework\TestCase;

// Klasa do testowania - prosta kalkulacja
class Calculator {
    public function add($a, $b) {
        return $a + $b;
    }

    public function subtract($a, $b) {
        return $a - $b;
    }

    public function multiply($a, $b) {
        return $a * $b;
    }

    public function divide($a, $b) {
        if ($b == 0) {
            throw new InvalidArgumentException("Nie można dzielić przez zero");
        }
        return $a / $b;
    }
}

// Testy jednostkowe dla Calculator
class CalculatorTest extends TestCase {
    private $calculator;

    protected function setUp(): void {
        $this->calculator = new Calculator();
    }

    public function testAdd() {
        $result = $this->calculator->add(2, 3);
        $this->assertEquals(5, $result);
    }

    public function testSubtract() {
        $result = $this->calculator->subtract(10, 4);
        $this->assertEquals(6, $result);
    }

    public function testMultiply() {
        $result = $this->calculator->multiply(3, 4);
        $this->assertEquals(12, $result);
    }

    public function testDivide() {
        $result = $this->calculator->divide(10, 2);
        $this->assertEquals(5, $result);
    }

    public function testDivideByZero() {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Nie można dzielić przez zero");
        $this->calculator->divide(10, 0);
    }
}