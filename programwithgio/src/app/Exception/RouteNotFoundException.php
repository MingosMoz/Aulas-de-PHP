<?php

declare(strict_types=1);

namespace App\Exception;

use Exception;

class RouteNotFoundException extends Exception
{
    public function __construct(string $message = '404 Not Found')
    {
        parent::__construct($message);
    }
}