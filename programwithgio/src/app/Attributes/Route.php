<?php

declare(strict_types=1);

namespace App\Attributes;

use App\Contracts\RouteInterface;
use Attribute;

#[Attribute(Attribute::TARGET_METHOD)]
class Route implements RouteInterface
{
    public string $routePath;
    public string $method;

    public function __construct(string $routePath, string $method = 'get')
    {
        $this->routePath = $routePath;
        $this->method = strtolower($method); // normaliza para minúsculo
    }

    public function register(): void
    {
        // Aqui você pode implementar a lógica de registro da rota
        // Exemplo: adicionar ao Router ou apenas deixar vazio por enquanto
    }
}