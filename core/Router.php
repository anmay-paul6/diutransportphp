<?php
class Router
{
    private static $routes = [
        ''                          => ['Home',    'index'],
        'home'                      => ['Home',    'index'],

        // Signup routes
        'student/signup'            => ['Student', 'signup'],
        'driver/signup'             => ['Driver',  'signup'],
        'admin/signup'              => ['Admin',   'signup'],

        // Admin routes
        'admin/dashboard'           => ['Admin',   'dashboard'],
        'admin/users'               => ['Admin',   'users'],
        'admin/buses'               => ['Admin',   'buses'],
        'admin/buses/add'           => ['Admin',   'addBus'],
        'admin/buses/edit/(:num)'   => ['Admin',   'editBus'],
        'admin/buses/delete/(:num)' => ['Admin',   'deleteBus'],
        'admin/transports'          => ['Admin',   'transports'],
        'admin/transports/delete/(:num)' => ['Admin', 'deleteTransport'],

        // Driver routes
        'driver/index'              => ['Driver',  'index'],
        'driver/logout'             => ['Driver',  'logout'],

        // Student routes
        'student/index'             => ['Student', 'index'],
        'student/logout'            => ['Student', 'logout'],
        'student/schedule'          => ['Student', 'schedule'],

        // Add other static or dynamic routes here...
    ];

    /**
     * Main route handling method.
     */
    public static function route($url)
    {
        $path = implode('/', $url);

        // 1. Exact match
        if (isset(self::$routes[$path])) {
            $controller = ucfirst(self::$routes[$path][0]) . 'Controller';
            $method     = self::$routes[$path][1];
            $params     = array_slice($url, count(explode('/', $path)));
            self::dispatch($controller, $method, $params);
            return;
        }

        // 2. Parameterized pattern match
        foreach (self::$routes as $pattern => $route) {
            $regex = '#^' . preg_replace(['/:num/', '/:any/'], ['(\d+)', '([^/]+)'], $pattern) . '$#';
            if ($pattern !== '' && preg_match($regex, $path, $matches)) {
                $controller = ucfirst($route[0]) . 'Controller';
                $method     = $route[1];
                $params     = array_slice($matches, 1);
                self::dispatch($controller, $method, $params);
                return;
            }
        }

        // 3. Raw fallback (e.g., /Controller/Method/Params...)
        $controller = !empty($url[0]) ? ucfirst($url[0]) . 'Controller' : 'HomeController';
        $method     = isset($url[1]) ? $url[1] : 'index';
        $params     = array_slice($url, 2);

        // 4. Dispatch with checks
        $controllerFile = __DIR__ . '/../app/controllers/' . $controller . '.php';
        if (!file_exists($controllerFile)) {
            self::error("Controller file '$controllerFile' not found.");
        }

        require_once $controllerFile;
        if (!class_exists($controller)) {
            self::error("Controller class '$controller' does not exist.");
        }

        $controllerInstance = new $controller();
        if (!method_exists($controllerInstance, $method)) {
            self::error("Method '$method' not found in controller '$controller'.");
        }

        call_user_func_array([$controllerInstance, $method], $params);
    }

    /**
     * Dispatch the controller and method.
     */
    private static function dispatch($controller, $method, $params)
    {
        $controllerFile = __DIR__ . '/../app/controllers/' . $controller . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;

            if (class_exists($controller)) {
                $controllerInstance = new $controller();

                if (method_exists($controllerInstance, $method)) {
                    call_user_func_array([$controllerInstance, $method], $params);
                    return;
                } else {
                    self::error("Method '$method' not found in controller '$controller'.");
                }
            } else {
                self::error("Controller class '$controller' does not exist.");
            }
        } else {
            self::error("Controller file '$controllerFile' not found.");
        }
    }

    /**
     * Error handler (404 fallback).
     */
  private static function error($msg, $code = 404)
{
    http_response_code($code);

    $errorPage = __DIR__ . '/../app/views/error/404.php'; // corrected path
    if (file_exists($errorPage)) {
        include $errorPage;
    } else {
        echo "<h1>404 - Page Not Found</h1><p>$msg</p>";
    }

    exit;
}


}
