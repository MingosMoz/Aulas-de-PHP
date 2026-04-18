<?php

declare(strict_types=1);

namespace App;

use App\Exceptions\RouteNotFoundException;

class Router
{
    /**
     * @var array<string, callable|array>
     */
    private array $routes = [];

    public function register(string $route, callable|array $action): self
    {
        $this->routes[$route] = $action;
        return $this;
    }

    public function resolve(string $requestUri): mixed
    {
        $route = explode('?', $requestUri)[0];
        $action = $this->routes[$route] ?? null;

        if (! $action) {
            throw new RouteNotFoundException("Rota não encontrada: {$route}");
        }

        if (is_callable($action)) {
            return call_user_func($action);
        }

        if (is_array($action)) {
            [$class, $method] = $action;

            if (! class_exists($class)) {
                throw new RouteNotFoundException("Classe não encontrada: {$class}");
            }

            $instance = new $class();

            if (! method_exists($instance, $method)) {
                throw new RouteNotFoundException("Método não encontrado: {$method} em {$class}");
            }

            return call_user_func([$instance, $method]);
        }

        throw new RouteNotFoundException("Ação inválida para rota: {$route}");
    }
}