<?php

declare(strict_types=1);

abstract class AbstractDepartment
{
    protected string $allowedIncident;
    private ?AbstractDepartment $next = null;

    public function next(AbstractDepartment $next): self
    {
        if ($this->next) {
            $this->next->next($next);
            return $this;
        }

        $this->next = $next;

        return $this;
    }

    public function handle(string $incident): void
    {
        if ($this->isSupport($incident)) {
            echo 'Handle ' . $incident . ' by ' . static::class . PHP_EOL;
            return;
        }

        $this->next->handle($incident);
    }

    protected function isSupport(string $incident): bool
    {
        return $this->allowedIncident === $incident;
    }
}

class FireDepartment extends AbstractDepartment
{
    protected string $allowedIncident = 'fire';
}

class PoliceDepartment extends AbstractDepartment
{
    protected string $allowedIncident = 'robbery';
}

class AmbulanceDepartment extends AbstractDepartment
{
    protected string $allowedIncident = 'cough';
}

class DefaultDepartment extends AbstractDepartment
{
    public function isSupport(string $incident): bool
    {
        return true;
    }
}

$police = new PoliceDepartment();
$fire = new FireDepartment();
$ambulance = new AmbulanceDepartment();
$default = new DefaultDepartment();

$chain = $police
    ->next($fire)
    ->next($ambulance)
    ->next($default);

// Handle cough by AmbulanceDepartment
$chain->handle('cough');

// Handle fire by FireDepartment
$chain->handle('fire');
