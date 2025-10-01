<?php

declare(strict_types=1);

class DatabaseConnections
{
    private static array $instances = [];

    private function __construct()
    {
    }

    public static function instance(): self
    {
        $instance = new self();

        return $instance;
    }

    public function instances(): array
    {
        return self::$instances;
    }
}

foreach (range(0, 15) as $_) {
    DatabaseConnections::instance();
}

echo count(DatabaseConnections::instance()->instances()) === 10;
