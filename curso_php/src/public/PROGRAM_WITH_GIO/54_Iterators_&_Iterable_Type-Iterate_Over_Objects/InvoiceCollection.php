<?php

namespace App;


class InvoiceCollection implements \Iterator
{
    private array $invoices;
    private int $position = 0;

    public function __construct(array $invoices)
    {
        $this->invoices = $invoices;
        $this->position = 0;
    }

    public function current(): mixed
    {
        echo __METHOD__ . PHP_EOL;
        return $this->invoices[$this->position];
    }

    public function next(): void
    {
        echo __METHOD__ . PHP_EOL;
        ++$this->position;
    }

    public function key(): mixed
    {
        echo __METHOD__ . PHP_EOL;
        return $this->position;
    }

    public function valid(): bool
    {
        echo __METHOD__ . PHP_EOL;
        return isset($this->invoices[$this->position]);
    }

    public function rewind(): void
    {
        echo __METHOD__ . PHP_EOL;
        $this->position = 0;
    }
}