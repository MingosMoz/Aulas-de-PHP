<?php



declare(strict_types=1);



namespace App;


use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Events\Dispatcher;
use Dotenv\Dotenv;
use Dotenv\Exception\InvalidPathException as DotenvInvalidPathException;
use Illuminate\Contracts\Container\Container as ContainerContract;

class Bootstrap
{
    protected ContainerContract $container;
    protected Config $config;

    public function __construct(ContainerContract $container)
    {
        $this->container = $container;
    }

    public function initDb(array $config): void
    {
        $capsule = new Capsule();
        $capsule->addConnection($config);
        $capsule->setEventDispatcher(new Dispatcher($this->container));
        $capsule->setAsGlobal();
        $capsule->bootEloquent();
    }

    

    public static function boot(ContainerContract $container): self
    {
        // Try to load .env from project root first (two levels up from src/app).
        // If not found, fall back to src folder; if still not found, continue silently.
        try {
            Dotenv::createImmutable(dirname(__DIR__, 2))->load();
        } catch (DotenvInvalidPathException $e) {
            try {
                Dotenv::createImmutable(dirname(__DIR__))->load();
            } catch (DotenvInvalidPathException $e) {
                // No .env found — proceed without throwing, environment variables
                // may be provided by the runtime or container.
            }
        }
        $instance = new self($container);
        $instance->config = new Config($_ENV);
        // Debug printing removed to avoid exposing DB credentials in the response.
        $instance->initDb($instance->config->db);

        return $instance;
    }
}

// Backwards-compatible App wrapper used by public entrypoints.
class App
{
    private ContainerContract $container;
    private ?Bootstrap $bootstrap = null;
    private mixed $router = null;
    private array $request = [];

    public function __construct(ContainerContract $container, mixed $maybeRouterOrRequest = null, mixed $maybeRequest = null, mixed $maybeConfig = null)
    {
        $this->container = $container;

        if ($maybeRouterOrRequest instanceof \App\Router) {
            $this->router = $maybeRouterOrRequest;
            if (is_array($maybeRequest)) {
                $this->request = $maybeRequest;
            }
        } elseif (is_array($maybeRouterOrRequest)) {
            $this->request = $maybeRouterOrRequest;
        }

        // Backwards-compatible behavior: if a Config instance was passed (legacy
        // usage in `public/index.php`), initialize DB immediately so the
        // application can run without an explicit ->boot() call.
        if ($maybeConfig instanceof Config) {
            $bs = new Bootstrap($this->container);
            $bs->initDb($maybeConfig->db);
            $this->bootstrap = $bs;
        }
    }

    /**
     * Initialize environment and DB by delegating to Bootstrap::boot.
     */
    public function boot(): self
    {
        $this->bootstrap = Bootstrap::boot($this->container);
        return $this;
    }

    /**
     * Run the router (if provided) using request info; returns $this for chaining.
     */
   public function run(): self
{
    if ($this->router) {
        $uri = $this->request['uri'] ?? ($_SERVER['REQUEST_URI'] ?? '/');
        $method = $this->request['method'] ?? ($_SERVER['REQUEST_METHOD'] ?? 'GET');

        try {
            $handler = $this->router->resolve($uri, $method);

            if (is_array($handler)) {
                [$controllerClass, $controllerMethod] = $handler;

                // Instancia o controller
                $controller = new $controllerClass();

                // Executa o método
                $response = $controller->$controllerMethod();

                // Se retornar uma View, renderiza
                if ($response instanceof \App\View) {
                    echo $response->render();
                } elseif (is_string($response)) {
                    echo $response;
                }
            }
        } catch (\Throwable $e) {
            http_response_code(500);
            echo "<h1>DEBUG ERROR</h1><pre>";
            echo get_class($e) . ": " . $e->getMessage() . "\n\n";
            echo $e->getTraceAsString();
            echo "</pre>";
            exit;
        }
    }

    return $this;
}
}