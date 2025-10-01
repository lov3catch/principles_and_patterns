<?php

declare(strict_types=1);

//Создайте к списку из книг (Имя автора, Название, год издания) три итератора,
// пробегающие список книг соответственно по трем полям по возрастанию


//$books = json_decode(file_get_contents(__DIR__ . '/items.json'), true);


//$sortByTitle = static function (array $a, array $b) {
//    return $a['title'] > $b['title'];
//};
//$sortByAuthor = static function (array $a, array $b) {
//    return $a['author'] > $b['author'];
//};
$sortByYear = static function (array $a, array $b) {
    return $a['year'] > $b['year'];
};

//uasort($books, $sortByYear);
//
//var_dump($books);
//die;

abstract class BookIterator implements Iterator
{
    protected array $books;
    protected int $current = 0;
    protected array $sortedKeys;

    public function __construct(array $books)
    {
        $booksCopy = $books;

        uasort($booksCopy, static function (array $a, array $b) {
            return $a['year'] > $b['year'];
        });

        $this->sortedKeys = array_keys($booksCopy);
        $this->books = $books;
    }

    public function current(): mixed
    {
        $key = $this->key();

        return $this->books[$key];
    }

    public function next(): void
    {
        $this->current++;
    }

    public function key(): mixed
    {
        return $this->sortedKeys[$this->current];
    }

    public function valid(): bool
    {
        return in_array($this->current, array_keys($this->sortedKeys));
    }

    public function rewind(): void
    {
        echo __FUNCTION__ . PHP_EOL;

        $this->current = 0;
    }

    protected function sort(): callable
    {
        $sortFieldName = static::field();

        return static function (array $a, array $b) use ($sortFieldName) {
            return $a[$sortFieldName] > $b[$sortFieldName];
        };
    }

    abstract protected function field(): string;
}

class IterateByTitle extends BookIterator
{
    protected function field(): string
    {
        return 'title';
    }
}

class IterateByAuthor extends BookIterator
{
    protected function field(): string
    {
        return 'author';
    }
}

class IterateByYear extends BookIterator
{
    protected function field(): string
    {
        return 'year';
    }
}

$books = json_decode(file_get_contents(__DIR__ . '/items.json'), true);
$bookSortedByYear = new IterateByYear($books);
$bookSortedByTitle = new IterateByTitle($books);
$bookSortedByAuthor = new IterateByAuthor($books);
