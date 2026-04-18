<?php

namespace App;

use ReflectionClass;
use ReflectionMethod;
use App\Attributes\Get;
use App\Attributes\Post;

class Router
{
    protected array $routes = [];
    protected Container $container;

    public function __construct(Container $container)
    {
        $this->container = $container;
    }

    public function get(string $path, array $handler): self
    {
        $this->routes['GET'][$path] = $handler;
        return $this;
    }

    public function post(string $path, array $handler): self
    {
        $this->routes['POST'][$path] = $handler;
        return $this;
    }

    // 🔑 Novo método para registrar controllers via atributos
    public function registerController(string $controllerClass): void
    {
        $refClass = new ReflectionClass($controllerClass);

        foreach ($refClass->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            foreach ($method->getAttributes() as $attribute) {
                $attr = $attribute->newInstance();

                if ($attr instanceof Get) {
                    $this->get($attr->path, [$controllerClass, $method->getName()]);
                }

                if ($attr instanceof Post) {
                    $this->post($attr->path, [$controllerClass, $method->getName()]);
                }
            }
        }
    }

    public function resolve(string $uri, string $method)
    {
        if (!isset($this->routes[$method][$uri])) {
            throw new \App\Exception\RouteNotFoundException("404 Not Found: {$method} {$uri}");
        }

        return $this->routes[$method][$uri];
    }
}