<?php

namespace App;

abstract class Field
{
    public function __construct(protected $name)
    {
        
    }

    abstract public function render(): string;
}