<?php

namespace App;

class invoice
{
    private string $id;

    public function __construct()
    {
        $this->id = uniqid('invoice');

        var_dump('__construct');
    }

   public function __clone()
   {
        $this->id = uniqid('invoice');

        var_dump('__clone');
   }
}