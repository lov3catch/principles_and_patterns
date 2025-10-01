<?php

declare(strict_types=1);

abstract class Writer
{
    public function do(): void
    {
        $file = __DIR__ . '/file.txt';

        $content = $this->content();

        file_put_contents($file, $content, FILE_APPEND);
    }

    abstract function content(): string;
}

class TimeWriter extends Writer
{

    function content(): string
    {
        return (new DateTimeImmutable())->format('Y-m-d') . PHP_EOL;
    }
}

class DateWriter extends Writer
{

    function content(): string
    {
        return (new DateTimeImmutable())->format('H:i:s') . PHP_EOL;
    }
}

(new DateWriter())->do();
(new TimeWriter())->do();
