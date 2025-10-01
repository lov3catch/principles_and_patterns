<?php

declare(strict_types=1);

abstract class Component
{
    public int $rang = 1;

    protected array $items = [];

    public function isComposite(): bool
    {
        return [] === $this->items;
    }

    public function incRang(): self
    {
        $this->rang++;

        return $this;
    }

    public function decRang(): self
    {
        $this->rang--;

        return $this;
    }
}

class Clan extends Component
{
    public function addItem(Group $group): self
    {
        $this->items[] = $group;

        return $this;
    }

    public function isComposite(): bool
    {
        return true;
    }

    public function incRang(): self
    {
        parent::incRang();

        if ($this->isComposite()) {
            foreach ($this->items as $item) {
                $item->incRang();
            }

            return $this;
        }

        return $this;
    }

    public function decRang(): self
    {
        parent::decRang();

        if ($this->isComposite()) {
            foreach ($this->items as $item) {
                $item->decRang();
            }

            return $this;
        }

        return $this;
    }
}

class Group extends Component
{

    public function addItem(Member $member): self
    {
        $this->items[] = $member;

        return $this;
    }

    public function isComposite(): bool
    {
        return true;
    }
}

class Member extends Component
{
    public function addItem(Group $group): self
    {
        return $this;
    }

    public function isComposite(): bool
    {
        return false;
    }
}

$groupA = new Group();
$groupA->addItem(new Member());
$groupA->addItem(new Member());


$groupB = new Group();
$groupB->addItem(new Member());
$groupB->addItem(new Member());
$groupB->addItem(new Member());

$groupC = new Group();

$clan = new Clan();
$clan->addItem($groupA);
$clan->addItem($groupB);
$clan->addItem($groupC);

$clan->incRang();

assert($clan->rang === 2);
assert($groupA->rang === 2);

$clan->decRang();
assert($clan->rang === 1);
assert($groupA->rang === 1);
