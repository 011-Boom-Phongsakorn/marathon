<?php

class Router {
    protected static $routes = [
        'GET' => [],
        'POST' => []
    ];

    public static function get($uri, $action, $middleware = null) {
        self::$routes['GET'][$uri] = ['action' => $action, 'middleware' => $middleware];
    }

    public static function post($uri, $action, $middleware = null) {
        self::$routes['POST'][$uri] = ['action' => $action, 'middleware' => $middleware];
    }

    public static function dispatch($uri, $method) {
        // Clean up the URI
        $uri = trim(parse_url($uri, PHP_URL_PATH), '/');
        $uri = preg_replace('#^marathon/public#', '', $uri); // Remove base path if present
        $uri = trim($uri, '/');
        $uri = $uri === '' ? '/' : $uri;

        foreach (self::$routes[$method] as $routePattern => $routeInfo) {
            // Convert route pattern to regex (e.g., /admin/users/{id} to /admin/users/(\d+))
            // This is a basic conversion, more robust regex can be built for other types
            $regex = preg_replace('#\{([a-zA-Z0-9_]+)\}#', '(?P<$1>[^/]+)', $routePattern);
            $regex = '#^' . $regex . '$#';

            if (preg_match($regex, $uri, $matches)) {
                $action = $routeInfo['action'];
                $middleware = $routeInfo['middleware'];
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY); // Extract named capture groups

                // Execute middleware if it exists
                if ($middleware) {
                    $middlewareClass = $middleware[0];
                    $middlewareMethod = $middleware[1];
                    $middlewareParam = isset($middleware[2]) ? $middleware[2] : null;

                    if (class_exists($middlewareClass) && method_exists($middlewareClass, $middlewareMethod)) {
                        if ($middlewareParam) {
                            $middlewareClass::$middlewareMethod($middlewareParam);
                        } else {
                            $middlewareClass::$middlewareMethod();
                        }
                    }
                }

                // Proceed to action
                if (is_callable($action)) {
                    call_user_func_array($action, $params);
                    return;
                }
                
                [$controller, $methodName] = $action;

                if (class_exists($controller) && method_exists($controller, $methodName)) {
                    $controllerInstance = new $controller();
                    // Call the method with extracted parameters
                    call_user_func_array([$controllerInstance, $methodName], $params);
                    return;
                }
            }
        }
        self::sendNotFound(); // If no route matches
    }
    
    private static function sendNotFound() {
        http_response_code(404);
        echo "404 Not Found"; // Or render a nice 404 page
        exit;
    }
}
