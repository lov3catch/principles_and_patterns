<?php

declare(strict_types=1);

include __DIR__ . '/../facade/solution.php';

 class CachedCalculator implements CalculatorInterface
{
     private CalculatorInterface $calculator;
     private array $cache;

     public function __construct()
    {
        $this->calculator = new CalculatorFacade();
        $this->cache = [];
    }

    public function add(int $a, int $b)
    {
        return $this->cachedExecutor(__FUNCTION__, $a, $b);
    }

     public function divide(int $a, int $b)
    {
        return $this->cachedExecutor(__FUNCTION__, $a, $b);
    }

     public function multiply(int $a, int $b)
    {
        return $this->cachedExecutor(__FUNCTION__, $a, $b);
    }

     public function subtract(int $a, int $b)
    {
        return $this->cachedExecutor(__FUNCTION__, $a, $b);
    }

     private function cachedExecutor(string $method, int $a, int $b)
     {
         $key = $method . $a . $b;

         if (in_array($key, array_keys($this->cache))) {
             return $this->cache[$key];
         }

         $this->cache[$key] = $this->calculator->$method($a, $b);

         return $this->cachedExecutor($method, $a, $b);
     }
 }

$calculator = new CachedCalculator();
assert(4 === $calculator->add(2, 2));
assert(2 === $calculator->divide(4, 2));
assert(9 === $calculator->multiply(3, 3));
assert(5 === $calculator->subtract(9, 4));
