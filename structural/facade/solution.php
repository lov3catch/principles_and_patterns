<?php

declare(strict_types=1);

interface CalculatorInterface
{
    public function add(int $a, int $b);

    public function divide(int $a, int $b);

    public function multiply(int $a, int $b);

    public function subtract(int $a, int $b);

}

class CalculatorFacade implements CalculatorInterface
{
    private SoapClient $soap;

    public function __construct()
    {
        $this->soap = new SoapClient('http://www.dneonline.com/calculator.asmx?WSDL');
    }

    public function add(int $a, int $b): int
    {
        $result = $this->soap->add(['intA' => $a, 'intB' => $b]);

        return $result->AddResult;
    }

    public function divide(int $a, int $b)
    {
        $result = $this->soap->divide(['intA' => $a, 'intB' => $b]);

        return $result->DivideResult;
    }

    public function multiply(int $a, int $b)
    {
        $result = $this->soap->multiply(['intA' => $a, 'intB' => $b]);

        return $result->MultiplyResult;
    }

    public function subtract(int $a, int $b)
    {
        $result = $this->soap->subtract(['intA' => $a, 'intB' => $b]);

        return $result->SubtractResult;
    }
}

$calculator = new CalculatorFacade();
assert(4 === $calculator->add(2, 2));
assert(2 === $calculator->divide(4, 2));
assert(9 === $calculator->multiply(3, 3));
assert(5 === $calculator->subtract(9, 4));
