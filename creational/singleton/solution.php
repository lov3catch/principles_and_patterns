<?php

declare(strict_types=1);

class DatabaseConnections
{
    private const int MAX_INSTANCE_COUNT = 10;
    private static array $instances = [];

    private function __construct()
    {
    }

    public static function instance(): self
    {
        if (count(self::$instances) < self::MAX_INSTANCE_COUNT) {
            $instance = new self();
            self::$instances[] = $instance;

            return $instance;
        }

        $key = array_rand(self::$instances);
        return self::$instances[$key];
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
