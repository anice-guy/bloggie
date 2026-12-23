<?php

class Router {
    private array $routes = [];

    public function get(string $route, callable $handler): void {
        $this->routes[] = ['GET', $route, $handler];
    }

    public function post(string $route, callable $handler): void {
        $this->routes[] = ['POST', $route, $handler];
    }

    public function delete(string $route, callable $handler): void {
        $this->routes[] = ['DELETE', $route, $handler];
    }

    public function dispatch(string $method, string $uri) {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';

        foreach($this->routes as [$routeMethod, $route, $handler]) {
            $regex = preg_replace('/\{(\w+)\}/', '(?<$1>[^/]+)', $route);

            if ($method == $routeMethod && preg_match("#^$regex$#D", $path, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $handler(...array_map('rawurldecode', $params));
                return;
            }
        }

        http_response_code(404);
        echo 'Page not found';
    }
}
