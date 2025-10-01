<?php

declare(strict_types=1);

class Sorter
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function sorted(string $method): array
    {
        $strategies = [
            'quick'  => new QuickSortStrategy(),
            'bubble' => new BubbleSortStrategy(),
        ];

        /**
         * @var SortStrategyInterface $strategy
         */
        $strategy = $strategies[$method];

        return $strategy->sort($this->data);
    }
}

interface SortStrategyInterface
{
    public function sort(array $data): array;
}

class QuickSortStrategy implements SortStrategyInterface
{

    public function sort(array $data): array
    {
        if (count($data) < 2) {
            return $data;
        }

        $pivot = $data[0];
        $left = array_filter(array_slice($data, 1), fn($item) => $item <= $pivot);
        $right = array_filter(array_slice($data, 1), fn($item) => $item > $pivot);

        return array_merge($this->sort($left), [$pivot], $this->sort($right));
    }
}

class BubbleSortStrategy implements SortStrategyInterface
{

    public function sort(array $data): array
    {
        $n = count($data);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($data[$j] > $data[$j + 1]) {
                    $temp = $data[$j];
                    $data[$j] = $data[$j + 1];
                    $data[$j + 1] = $temp;
                }
            }
        }

        return $data;
    }
}

$data = [2, 4, 1, 3, 5];
$sorter = new Sorter($data);

$quickSortResult = $sorter->sorted('quick');
$bubbleSortResult = $sorter->sorted('bubble');

assert([1, 2, 3, 4, 5] === $quickSortResult);
assert([1, 2, 3, 4, 5] === $bubbleSortResult);
