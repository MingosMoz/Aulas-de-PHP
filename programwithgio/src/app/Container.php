<?php

declare(strict_types=1);

namespace App;

use Illuminate\Container\Container as IlluminateContainer;

// Small adapter to keep existing code that calls $container->set(...)
// and still be compatible with Illuminate's container and the Container contract.
class Container extends IlluminateContainer
{
    /**
     * Lightweight compatibility method used in this project.
     * If $concrete is a class name (string) it will be bound; if a callable, binds callable.
     */
    public function set($abstract, $concrete = null): void
    {
        if ($concrete === null) {
            // If only one argument provided, treat as instance binding when it's an object
            if (is_object($abstract)) {
                $this->instance(get_class($abstract), $abstract);
            }
            return;
        }

        // Delegate to bind — Illuminate Container accepts class name or closure.
        $this->bind($abstract, $concrete);
    }
}
