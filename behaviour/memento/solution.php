<?php

declare(strict_types=1);

class TextEditor
{
    private array $state = ['line' => 1];

    public function snapshot(History $history): self
    {
        $history->add(new Snapshot($this->state));

        return $this;
    }

    public function restore(History $history): self
    {
        $this->state = $history->pop()->state();

        return $this;
    }

    public function cursorUp(): self
    {
        if (1 === $this->state['line']) {
            return $this;
        }

        $this->state['line'] += 1;

        return $this->cursorUp();
    }

    public function cursorDown(): self
    {
        $this->state['line'] += 1;

        return $this;
    }
}

class Snapshot
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function state(): array
    {
        return $this->data;
    }
}

class History
{
    private array $memory = [];

    public function add(Snapshot $memento): self
    {
        $this->memory[] = $memento;

        return $this;
    }

    public function pop(): Snapshot
    {
        return array_pop($this->memory);
    }
}

$history = new History();

# Line: 1
$textEditor = new TextEditor();
$textEditor->snapshot($history);

# Move to line: 2
$textEditor->cursorDown();
# Move to line: 3
$textEditor->cursorDown();

# Line: 1
$textEditor->restore($history);
