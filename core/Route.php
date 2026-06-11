<?php

declare(strict_types = 1);

namespace Core;

class Route
{
    public $routes = [];

    /** @var array<string, string> */
    private static array $params = [];

    public function addRoute($httpMethod, $uri, $controller, $middleware = null)
    {
        if (is_string($controller)) {
            $data = [
                'class'      => $controller,
                'method'     => '__invoke',
                'middleware' => $middleware,
            ];
        }

        if (is_array($controller)) {
            $data = [
                'class'      => $controller[0],
                'method'     => $controller[1],
                'middleware' => $middleware,
            ];
        }

        $this->routes[$httpMethod][$uri] = $data;
    }

    public function get($uri, $controller, $middleware = null)
    {
        $this->addRoute('GET', $uri, $controller, $middleware);

        return $this;
    }

    public function post($uri, $controller, $middleware = null)
    {
        $this->addRoute('POST', $uri, $controller, $middleware);

        return $this;
    }

    public function put($uri, $controller, $middleware = null)
    {
        $this->addRoute('PUT', $uri, $controller, $middleware);

        return $this;
    }

    public function delete($uri, $controller, $middleware = null)
    {
        $this->addRoute('DELETE', $uri, $controller, $middleware);

        return $this;
    }

    public static function params(): array
    {
        return self::$params;
    }

    /**
     * @return array<string, string>|null
     */
    private function matchUri(string $pattern, string $uri): ?array
    {
        $patternParts = explode('/', trim($pattern, '/'));
        $uriParts     = explode('/', trim($uri, '/'));

        if (count($patternParts) !== count($uriParts)) {
            return null;
        }

        $params = [];

        foreach ($patternParts as $i => $part) {
            if (preg_match('/^{([a-zA-Z_][a-zA-Z0-9_]*)}$/', $part, $matches)) {
                $params[$matches[1]] = $uriParts[$i];

                continue;
            }

            if ($part !== $uriParts[$i]) {
                return null;
            }
        }

        return $params;
    }

    public function run()
    {
        $uri = parse_url($_SERVER['REQUEST_URI'])['path'];

        $httpMethod = request()->post('__method', $_SERVER['REQUEST_METHOD']);

        self::$params = [];
        $routeInfo    = null;

        if (isset($this->routes[$httpMethod][$uri])) {
            $routeInfo = $this->routes[$httpMethod][$uri];
        } elseif (isset($this->routes[$httpMethod])) {
            foreach ($this->routes[$httpMethod] as $pattern => $info) {
                $params = $this->matchUri($pattern, $uri);

                if ($params !== null) {
                    self::$params = $params;
                    $routeInfo    = $info;

                    break;
                }
            }
        }

        if ($routeInfo === null) {
            abort(404);
        }

        $class      = $routeInfo['class'];
        $method     = $routeInfo['method'];
        $middleware = $routeInfo['middleware'];

        if ($middleware) {
            $m = new $middleware();
            if ($m->handle() === false) {
                return;
            }
        }

        $c = new $class();
        $c->$method();
    }
}
